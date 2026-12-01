<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('audiencias')) {
            Schema::table('audiencias', function (Blueprint $table) {
                if (!Schema::hasColumn('audiencias', 'google_event_id')) {
                    $table->string('google_event_id')->nullable();
                }
                // Se houver outros campos do Google nessa migration, faça a mesma verificação:
                // if (!Schema::hasColumn('audiencias', 'outro_campo')) {
                //     $table->...('outro_campo')->nullable();
                // }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('audiencias')) {
            Schema::table('audiencias', function (Blueprint $table) {
                if (Schema::hasColumn('audiencias', 'google_event_id')) {
                    $table->dropColumn('google_event_id');
                }
            });
        }
    }
};
