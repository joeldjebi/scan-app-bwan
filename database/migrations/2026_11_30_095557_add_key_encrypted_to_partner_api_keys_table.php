<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Copie chiffrée (APP_KEY) de la clé API, pour que l'admin puisse l'afficher de nouveau.
 * Les clés créées avant cette migration n'ont que leur hachage : elles restent non affichables.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partner_api_keys', function (Blueprint $table) {
            $table->text('key_encrypted')->nullable()->after('key_hash');
        });
    }

    public function down(): void
    {
        Schema::table('partner_api_keys', function (Blueprint $table) {
            $table->dropColumn('key_encrypted');
        });
    }
};
