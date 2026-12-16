<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // en_attente | approuve | refuse
            // « approuve » par défaut : les comptes existants et ceux créés par l'administration restent actifs.
            $table->string('statut_compte', 20)->default('approuve')->index()->after('role');
            $table->foreignId('valide_par')->nullable()->after('statut_compte')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('valide_le')->nullable()->after('valide_par');
            $table->string('motif_refus_compte', 300)->nullable()->after('valide_le');
        });

        // Les comptes déjà présents avant la vérification d'e-mail ne doivent pas être bloqués.
        DB::table('users')->whereNull('email_verified_at')->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('valide_par');
            $table->dropColumn(['statut_compte', 'valide_le', 'motif_refus_compte']);
        });
    }
};
