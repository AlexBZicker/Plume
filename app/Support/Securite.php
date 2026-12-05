<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

use function Illuminate\Support\defer;

class Securite
{
    private const BASE32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /** E-mail d'alerte, envoyé après la réponse ; une panne d'envoi ne bloque rien. */
    public static function alerter(User $user, string $sujet, string $detail, ?string $adresse = null): void
    {
        $adresse ??= $user->email;
        $texte = "Bonjour {$user->name},\n\n$detail\n\nDate : ".now()->format('d/m/Y à H:i')
            ."\nAppareil : ".self::appareil(request()->userAgent()).' — adresse IP : '.(request()->ip() ?? 'inconnue')
            ."\n\nSi ce n’est pas vous, changez votre mot de passe sans attendre : ".route('oubli');

        $envoyer = function () use ($adresse, $sujet, $texte) {
            try {
                Mail::raw($texte, fn ($m) => $m->to($adresse)->subject("Plume — $sujet"));
            } catch (\Throwable $e) {
                report($e);
            }
        };
        // En console, il n'y a pas de « fin de requête » à attendre.
        app()->runningInConsole() && ! app()->runningUnitTests() ? $envoyer() : defer($envoyer);
    }

    public static function enregistrerConnexion(User $user): void
    {
        DB::table('connexions')->insert([
            'user_id' => $user->id,
            'ip' => request()->ip(),
            'appareil' => self::appareil(request()->userAgent()),
            'created_at' => now(),
        ]);
        // L'historique n'est gardé que 90 jours.
        DB::table('connexions')->where('user_id', $user->id)->where('created_at', '<', now()->subDays(90))->delete();

        self::alerter($user, 'nouvelle connexion', 'Une connexion à votre compte vient d’avoir lieu.');
    }

    /** « Firefox sur Windows » à partir de l'identifiant du navigateur. */
    public static function appareil(?string $agent): string
    {
        $trouver = function (array $liste) use ($agent) {
            foreach ($liste as $motif => $nom) {
                if (str_contains((string) $agent, $motif)) {
                    return $nom;
                }
            }

            return null;
        };
        $navigateur = $trouver(['Edg' => 'Edge', 'OPR' => 'Opera', 'Firefox' => 'Firefox', 'Chrome' => 'Chrome', 'CriOS' => 'Chrome', 'Safari' => 'Safari']);
        $systeme = $trouver(['iPhone' => 'iPhone', 'iPad' => 'iPad', 'Android' => 'Android', 'Windows' => 'Windows', 'Mac OS' => 'Mac', 'Linux' => 'Linux']);

        return ($navigateur ?? 'Navigateur inconnu').($systeme ? " sur $systeme" : '');
    }

    // --- A2F : codes à usage unique (TOTP, RFC 6238 : SHA-1, 6 chiffres, 30 secondes) ---

    public static function nouveauSecret(): string
    {
        return implode('', array_map(fn () => self::BASE32[random_int(0, 31)], range(1, 32)));
    }

    public static function code(string $secret, int $pas): string
    {
        $bits = implode('', array_map(fn ($c) => str_pad(decbin(strpos(self::BASE32, $c)), 5, '0', STR_PAD_LEFT), str_split($secret)));
        $cle = implode('', array_map(fn ($o) => chr(bindec($o)), str_split(substr($bits, 0, intdiv(strlen($bits), 8) * 8), 8)));
        $h = hash_hmac('sha1', pack('J', $pas), $cle, true);
        $debut = ord($h[19]) & 0x0F;
        $nombre = unpack('N', substr($h, $debut, 4))[1] & 0x7FFFFFFF;

        return str_pad((string) ($nombre % 1_000_000), 6, '0', STR_PAD_LEFT);
    }

    /** Pas de temps correspondant au code (avec 30 s de tolérance), ou null. */
    public static function verifier(string $secret, string $saisie): ?int
    {
        $saisie = preg_replace('/\s/', '', $saisie);
        $maintenant = intdiv(now()->getTimestamp(), 30);
        foreach ([0, -1, 1] as $ecart) {
            if (hash_equals(self::code($secret, $maintenant + $ecart), $saisie)) {
                return $maintenant + $ecart;
            }
        }

        return null;
    }

    /** Valide un code de l'application ou un code de secours, et le consomme. */
    public static function utiliserCode(User $user, string $saisie): bool
    {
        $pas = self::verifier(Crypt::decryptString($user->a2f_secret), $saisie);
        if ($pas !== null && $pas > (int) $user->a2f_pas) {
            $user->forceFill(['a2f_pas' => $pas])->save();

            return true;
        }

        $codes = json_decode((string) $user->a2f_codes, true) ?: [];
        foreach ($codes as $i => $empreinte) {
            if (Hash::check(strtolower(trim($saisie)), $empreinte)) {
                unset($codes[$i]);
                $user->forceFill(['a2f_codes' => json_encode(array_values($codes))])->save();
                self::alerter($user, 'code de secours utilisé', 'Un code de secours A2F vient d’être utilisé. Il vous en reste '.count($codes).'.');

                return true;
            }
        }

        return false;
    }
}
