<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Francais;
use App\Support\Securite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_conjugaison_et_correction(): void
    {
        $f = fn ($v, $t, $n) => Francais::conjuguer($v, $t, $n)[0];

        $this->assertSame('mangeons', $f('manger', 'present', 3));
        $this->assertSame('mangions', $f('manger', 'imparfait', 3));
        $this->assertSame('commençais', $f('commencer', 'imparfait', 0));
        $this->assertSame('finissaient', $f('finir', 'imparfait', 5));
        $this->assertSame('étions', $f('être', 'imparfait', 3));
        $this->assertSame('irai', $f('aller', 'futur', 0));
        $this->assertSame('a réussi', $f('réussir', 'passe', 2));
        $this->assertContains('suis allée', Francais::conjuguer('aller', 'passe', 0));
        $this->assertSame("j'", Francais::sujet(0, 'ai eu'));
        $this->assertSame('juste', Francais::corriger(' Étais. ', ['étais']));
        $this->assertSame('accents', Francais::corriger('etais', ['étais']));
        $this->assertSame('faux', Francais::corriger('était', ['étais']));
        $this->assertNull(Francais::question('c:inconnu:present:0'));
        $this->assertNull(Francais::question('g:a-a:99'));

        $this->assertSame('mangerions', $f('manger', 'conditionnel', 3));
        $this->assertSame('pourrais', $f('pouvoir', 'conditionnel', 0));
        $this->assertSame('mangions', $f('manger', 'subjonctif', 3));
        $this->assertSame('finisse', $f('finir', 'subjonctif', 0));
        $this->assertSame('fassiez', $f('faire', 'subjonctif', 4));
        $this->assertSame("que j'", Francais::question('c:avoir:subjonctif:0')['sujet']);
        $this->assertSame("qu'il", Francais::question('c:être:subjonctif:2')['sujet']);

        $d = fn ($s) => Francais::diagnostiquer('c:travailler:passe:0', $s);
        $this->assertStringContainsString('passé surcomposé', $d('ai eu travaillé'));
        $this->assertStringContainsString('plus-que-parfait', $d('avais travaillé'));
        $this->assertStringContainsString('futur simple', $d('travaillerai'));
        $this->assertStringContainsString('« nous »', $d('avons travaillé'));
        $this->assertStringContainsString('aucun temps', $d('travaillu'));

        // Toutes les conjugaisons et toutes les questions sont bien formées.
        foreach (Francais::verbes() as $v) {
            foreach (array_keys(Francais::TEMPS) as $t) {
                for ($n = 0; $n < 6; $n++) {
                    $this->assertNotEmpty($f($v, $t, $n), "$v $t $n");
                }
            }
        }
        foreach (config('cours.lecons') as $slug => $lecon) {
            foreach ($lecon['questions'] as $i => $q) {
                $this->assertSame(count($q['c']), count(array_unique($q['c'])), "$slug:$i");
                $this->assertNotNull(Francais::question("g:$slug:$i"));
            }
        }
    }

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/')->assertRedirect('/connexion');
        $this->get('/connexion')->assertOk();
        $this->get('/inscription')->assertOk();
    }

    public function test_inscription_puis_toutes_les_pages(): void
    {
        foreach (['/mentions-legales', '/conditions-utilisation', '/confidentialite'] as $page) {
            $this->get($page)->assertOk()->assertSee('Tous droits réservés');
        }
        $this->post('/inscription', [
            'name' => 'Sans accord', 'email' => 'non@example.test',
            'password' => 'motdepasse-test', 'password_confirmation' => 'motdepasse-test',
        ])->assertSessionHasErrors('conditions');

        $this->post('/inscription', [
            'conditions' => '1', 'name' => 'Camille', 'email' => 'camille@example.test',
            'password' => 'motdepasse-test', 'password_confirmation' => 'motdepasse-test',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        foreach (['/', '/cours', '/cours/a-a', '/conjugaison', '/conjugaison?verbe=être&temps=futur', '/dictee', '/revision'] as $page) {
            $this->get($page)->assertOk();
        }
        $this->get('/cours/inconnu')->assertNotFound();
    }

    public function test_le_profil_protege_l_email_et_le_mot_de_passe(): void
    {
        $user = User::factory()->create(); // mot de passe de la fabrique : « password »
        $this->actingAs($user)->get('/profil')->assertOk();
        $this->assertSame(20, $user->fresh()->objectif);

        // Le pseudo seul : pas besoin du mot de passe.
        $this->put('/profil', ['name' => 'Nouveau', 'email' => $user->email])->assertSessionHasNoErrors();
        $this->assertSame('Nouveau', $user->fresh()->name);

        $this->put('/profil', ['name' => 'Nouveau', 'email' => 'autre@example.test'])->assertSessionHasErrors('mot_de_passe_actuel');
        $this->put('/profil', ['name' => 'Nouveau', 'email' => 'autre@example.test', 'mot_de_passe_actuel' => 'password'])->assertSessionHasNoErrors();
        $this->assertSame($user->email, $user->fresh()->email); // pas avant confirmation
        $lien = $this->dernierLien('Confirmez');
        $this->get($lien.'x')->assertForbidden(); // signature altérée
        $this->get($lien)->assertRedirect('/profil');
        $this->assertSame('autre@example.test', $user->fresh()->email);
        $this->get($lien)->assertForbidden(); // à usage unique

        $nouveau = ['password' => 'nouveau-secret-1', 'password_confirmation' => 'nouveau-secret-1'];
        $this->put('/profil/mot-de-passe', $nouveau + ['mot_de_passe_actuel' => 'faux'])->assertSessionHasErrors('mot_de_passe_actuel');
        $this->put('/profil/mot-de-passe', $nouveau + ['mot_de_passe_actuel' => 'password'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('nouveau-secret-1', $user->fresh()->password));
    }

    public function test_mot_de_passe_oublie(): void
    {
        $user = User::factory()->create();

        $this->post('/mot-de-passe-oublie', ['email' => 'inconnu@example.test'])->assertSessionHas('message');
        $this->assertCount(0, $this->messages());
        $this->post('/mot-de-passe-oublie', ['email' => $user->email])->assertSessionHas('message');

        $lien = $this->dernierLien('Réinitialiser');
        $this->get($lien)->assertOk();
        $jeton = basename(parse_url($lien, PHP_URL_PATH));
        $donnees = ['token' => $jeton, 'email' => $user->email, 'password' => 'tout-nouveau-1', 'password_confirmation' => 'tout-nouveau-1'];
        $this->post('/reinitialiser', $donnees)->assertRedirect('/connexion');
        $this->assertTrue(Hash::check('tout-nouveau-1', $user->fresh()->password));
        $this->post('/reinitialiser', $donnees)->assertSessionHasErrors('email');
    }

    public function test_export_rappel_et_suppression_du_compte(): void
    {
        $user = User::factory()->create();
        DB::table('reponses')->insert(['user_id' => $user->id, 'cle' => 'g:a-a:0', 'juste' => true, 'created_at' => now()]);
        $this->actingAs($user);

        $export = $this->get('/profil/donnees')->assertDownload('mes-donnees-plume.json')->streamedContent();
        $this->assertStringContainsString('g:a-a:0', $export);
        $this->assertStringNotContainsString($user->password, $export);

        $this->artisan('plume:rappels')->assertSuccessful();
        $this->assertCount(0, $this->messages('objectif du jour')); // pas demandé
        $this->put('/profil/rappel', ['rappel' => '1']);
        $this->artisan('plume:rappels')->assertSuccessful();
        $this->assertCount(1, $this->messages('objectif du jour'));

        $this->delete('/profil', ['mot_de_passe_suppression' => 'faux'])->assertSessionHasErrors();
        $this->delete('/profil', ['mot_de_passe_suppression' => 'password'])->assertRedirect('/connexion');
        $this->assertGuest();
        $this->assertNull($user->fresh());
        $this->assertSame(0, DB::table('reponses')->where('user_id', $user->id)->count());
    }

    public function test_a2f_alertes_et_appareils(): void
    {
        // Vecteur de la RFC 6238 (T = 59 s).
        $this->assertSame('287082', Securite::code('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', 1));

        $user = User::factory()->create();
        $identifiants = ['email' => $user->email, 'password' => 'password'];
        $this->post('/connexion', $identifiants)->assertRedirect('/');
        $this->assertCount(1, $this->messages('nouvelle connexion'));
        $this->assertSame(1, DB::table('connexions')->where('user_id', $user->id)->count());

        $this->post('/profil/a2f/preparer', ['mot_de_passe_actuel' => 'password']);
        $secret = session('a2f_nouveau');
        $this->post('/profil/a2f', ['code' => '000000x'])->assertSessionHasErrors('code');
        $pas = intdiv(now()->getTimestamp(), 30);
        $this->post('/profil/a2f', ['code' => Securite::code($secret, $pas)])->assertSessionHas('secours');
        $secours = session('secours')[0];
        $this->get('/profil/securite')->assertOk();
        $this->assertCount(1, $this->messages('A2F activée'));
        $this->post('/deconnexion');

        // Le mot de passe seul ne suffit plus.
        $this->post('/connexion', $identifiants)->assertRedirect('/a2f');
        $this->assertGuest();
        $this->get('/')->assertRedirect('/connexion');
        $this->get('/a2f')->assertOk();
        $this->post('/a2f', ['code' => Securite::code($secret, $pas)])->assertSessionHasErrors('code'); // déjà utilisé
        $this->post('/a2f', ['code' => $secours])->assertRedirect();
        $this->assertAuthenticatedAs($user);

        $this->post('/deconnexion');
        $this->post('/connexion', $identifiants);
        $this->post('/a2f', ['code' => $secours])->assertSessionHasErrors('code'); // code de secours consommé
    }

    public function test_classement_sur_demande_sans_points_repetes(): void
    {
        $moi = User::factory()->create(['name' => 'Plumeau']);
        $autre = User::factory()->create(['name' => 'Discret']);
        foreach ([$moi, $moi, $autre] as $u) {
            DB::table('reponses')->insert(['user_id' => $u->id, 'cle' => 'd:0', 'juste' => true, 'created_at' => now()]);
        }

        $this->actingAs($moi)->get('/classement')->assertOk()->assertDontSee('Discret')->assertViewHas('rangs', fn ($r) => $r->isEmpty());
        $this->put('/profil/classement', ['classement' => 1]);
        $this->get('/classement')->assertViewHas('rangs', fn ($r) => $r->count() === 1 && (int) $r[0]->points === 1)->assertDontSee('Discret');
        $this->get('/classement?periode=toujours')->assertSee('Plumeau (vous)');
    }

    private function messages(?string $sujet = null)
    {
        return app('mailer')->getSymfonyTransport()->messages()
            ->filter(fn ($m) => ! $sujet || str_contains($m->getOriginalMessage()->getSubject(), $sujet))->values();
    }

    private function dernierLien(string $sujet): string
    {
        preg_match('#https?://\S+#', $this->messages($sujet)->last()->getOriginalMessage()->getTextBody(), $m);

        return $m[0];
    }

    public function test_seul_un_administrateur_gere_le_contenu(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->post('/admin/dictees', ['phrase' => 'Interdit.'])->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['admin' => true])->save();
        $this->actingAs($admin)->get('/admin')->assertOk();

        $this->post('/admin/lecons', ['titre' => 'Essai', 'niveau' => 'Débutant', 'texte' => 'Règle.'])->assertRedirect();
        $id = DB::table('lecons')->where('slug', 'essai')->value('id');
        $this->get("/admin/lecons/$id")->assertOk();
        $this->get('/cours/essai')->assertNotFound(); // pas encore de question

        $this->post("/admin/lecons/$id/questions", ['enonce' => 'Un ___', 'choix' => 'seul'])->assertSessionHasErrors('choix');
        foreach (['Un ___', 'Deux ___'] as $enonce) {
            $this->post("/admin/lecons/$id/questions", ['enonce' => $enonce, 'choix' => "oui\nnon"]);
        }
        // Après suppression de la première question, la seconde garde son numéro.
        $this->delete('/admin/questions/'.DB::table('questions')->where('lecon_id', $id)->min('id'));
        $this->get('/cours/essai')->assertOk()->assertSee('Deux ___')->assertSee('g:essai:1');
    }

    public function test_les_badges_sont_dates_et_restent_acquis(): void
    {
        $user = User::factory()->create();
        foreach (['2026-01-01 08:30:00', '2026-01-02 09:00:00', '2026-01-03 10:15:00'] as $date) {
            DB::table('reponses')->insert(['user_id' => $user->id, 'cle' => 'g:a-a:0', 'juste' => true, 'created_at' => $date]);
        }

        $badges = $this->actingAs($user)->get('/')->assertSee('01/01/2026 à 08:30')->viewData('badges');

        $this->assertSame('2026-01-03 10:15:00', $badges['3 jours de suite']->toDateTimeString());
        $this->assertNull($badges['30 jours de suite']);
    }

    public function test_une_erreur_est_a_revoir_jusqu_a_etre_reussie(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from('/cours/a-a')->post('/repondre', ['cle' => 'g:a-a:0', 'reponse' => 'à'])->assertRedirect('/cours/a-a');
        $this->get('/cours/a-a')->assertSee('Ce n’est pas ça.');
        $this->get('/')->assertViewHas('aRevoir', 1)->assertViewHas('serie', 1);

        $this->post('/repondre', ['cle' => 'g:a-a:0', 'reponse' => 'a']);
        $this->get('/')->assertViewHas('aRevoir', 0)->assertViewHas('justes', 1);
    }
}
