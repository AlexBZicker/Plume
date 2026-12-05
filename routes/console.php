<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

Artisan::command('plume:admin {email} {--retirer}', function (string $email) {
    $user = App\Models\User::where('email', $email)->first();
    if (! $user) {
        $this->error('Aucun compte avec cet e-mail.');

        return 1;
    }
    $user->forceFill(['admin' => ! $this->option('retirer')])->save();
    App\Support\Securite::alerter($user, 'droits modifiés', $user->admin ? 'Votre compte est devenu administrateur.' : 'Votre compte n’est plus administrateur.');
    $this->info($user->name.($user->admin ? ' est administrateur.' : ' n’est plus administrateur.'));
})->purpose('Donner ou retirer les droits d’administration');

Artisan::command('plume:mail {adresse}', function (string $adresse) {
    Mail::raw('Le serveur d’e-mails de Plume fonctionne.', fn ($m) => $m->to($adresse)->subject('Plume — essai'));
    $this->info("Message confié au transport « ".config('mail.default')." ».");
})->purpose('Envoyer un e-mail d’essai');

Artisan::command('plume:rappels', function () {
    $envoyes = 0;
    foreach (App\Models\User::where('rappel', true)->lazyById() as $user) {
        $justes = DB::table('reponses')->where('user_id', $user->id)->where('juste', true)->where('created_at', '>=', today())->count();
        if ($justes >= $user->objectif) {
            continue;
        }
        try {
            Mail::raw(
                "Bonjour {$user->name},\n\nAujourd’hui : $justes / {$user->objectif} bonnes réponses. Il reste un peu de temps !\n".route('accueil')
                ."\n\nPour ne plus recevoir ce rappel, décochez-le dans votre profil : ".route('profil'),
                fn ($m) => $m->to($user->email)->subject('Plume — votre objectif du jour'),
            );
            $envoyes++;
        } catch (Throwable $e) {
            report($e);
        }
    }
    $this->info("$envoyes rappel(s) envoyé(s).");
})->purpose('Rappeler l’objectif du jour aux personnes qui l’ont demandé');

Schedule::command('plume:rappels')->dailyAt('18:00');
// Durée annoncée dans la politique de confidentialité : les connexions ne sont gardées que 90 jours.
Schedule::call(fn () => DB::table('connexions')->where('created_at', '<', now()->subDays(90))->delete())->daily();
