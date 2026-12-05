<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('objectif')->default(10);
        });

        Schema::create('reponses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('cle', 80);
            $table->boolean('juste');
            $table->timestamp('created_at');
            $table->index(['user_id', 'cle']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponses');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('objectif'));
    }
};
