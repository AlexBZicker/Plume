<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('a2f_secret')->nullable();            // chiffré avec APP_KEY
            $table->text('a2f_codes')->nullable();             // empreintes des codes de secours
            $table->unsignedBigInteger('a2f_pas')->nullable(); // dernier code utilisé : pas de rejeu
        });

        Schema::create('connexions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('ip', 45)->nullable();
            $table->string('appareil', 100);
            $table->timestamp('created_at');
            $table->index(['user_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('connexions');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['a2f_secret', 'a2f_codes', 'a2f_pas']));
    }
};
