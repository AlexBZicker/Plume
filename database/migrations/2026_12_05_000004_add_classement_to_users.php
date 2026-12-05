<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Personne n'apparaît au classement sans l'avoir demandé.
        Schema::table('users', fn (Blueprint $table) => $table->boolean('classement')->default(false));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('classement'));
    }
};
