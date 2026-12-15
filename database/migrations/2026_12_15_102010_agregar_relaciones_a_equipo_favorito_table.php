<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipo_favorito', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('equipo_id')
                ->after('user_id')
                ->constrained('equipos')
                ->cascadeOnDelete();

            $table->unique(['user_id', 'equipo_id']);
        });
    }

    public function down(): void
    {
        Schema::table('equipo_favorito', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['equipo_id']);
            $table->dropUnique(['user_id', 'equipo_id']);

            $table->dropColumn(['user_id', 'equipo_id']);
        });
    }
};
