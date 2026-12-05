<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('admin')->default(false));

        // « numero » est enregistré dans les réponses : il n'est jamais réattribué,
        // d'où la suppression douce.
        Schema::create('lecons', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('titre', 100);
            $table->string('niveau', 20);
            $table->text('texte');
            $table->text('exemples')->nullable();
            $table->softDeletes();
        });
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecon_id')->constrained('lecons')->cascadeOnDelete();
            $table->unsignedInteger('numero');
            $table->string('enonce');
            $table->json('choix');
            $table->string('explication', 500)->nullable();
            $table->softDeletes();
            $table->unique(['lecon_id', 'numero']);
        });
        Schema::create('dictees', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('numero')->unique();
            $table->string('phrase', 500);
            $table->softDeletes();
        });

        // Import du contenu initial (config/cours.php), en gardant les numéros.
        $initial = require config_path('cours.php');
        foreach ($initial['lecons'] as $slug => $lecon) {
            $id = DB::table('lecons')->insertGetId([
                'slug' => $slug,
                'titre' => $lecon['titre'],
                'niveau' => $lecon['niveau'],
                'texte' => implode("\n", $lecon['texte']),
                'exemples' => implode("\n", $lecon['exemples']),
            ]);
            foreach ($lecon['questions'] as $numero => $q) {
                DB::table('questions')->insert([
                    'lecon_id' => $id,
                    'numero' => $numero,
                    'enonce' => $q['q'],
                    'choix' => json_encode($q['c'], JSON_UNESCAPED_UNICODE),
                    'explication' => $q['e'],
                ]);
            }
        }
        foreach ($initial['dictees'] as $numero => $phrase) {
            DB::table('dictees')->insert(compact('numero', 'phrase'));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
        Schema::dropIfExists('lecons');
        Schema::dropIfExists('dictees');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('admin'));
    }
};
