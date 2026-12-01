<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('audiencias', 'duracao_minutos')) {
            Schema::table('audiencias', function (Blueprint $table) {
                $table->unsignedInteger('duracao_minutos')->default(60);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('audiencias', 'duracao_minutos')) {
            Schema::table('audiencias', function (Blueprint $table) {
                $table->dropColumn('duracao_minutos');
            });
        }
    }
};

