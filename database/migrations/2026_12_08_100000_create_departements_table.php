<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departements', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('code', 10)->unique();
            $table->timestamps();
        });

        // Un utilisateur (responsable de classe ou chef) appartient à un département
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('departement_id')->nullable()->after('effectif')
                ->constrained('departements')->nullOnDelete();
        });

        // Une salle peut être rattachée à un département (null = salle commune)
        Schema::table('salles', function (Blueprint $table) {
            $table->foreignId('departement_id')->nullable()->after('validation_requise')
                ->constrained('departements')->nullOnDelete();
            $table->string('type')->default('salle')->after('batiment');
            $table->smallInteger('etage')->default(0)->after('type');
            $table->boolean('accessible_pmr')->default(false)->after('etage');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->string('motif')->default('cours')->after('effectif');
            $table->text('motif_refus')->nullable()->after('statut');
            $table->foreignId('traitee_par')->nullable()->after('motif_refus')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('traitee_le')->nullable()->after('traitee_par');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('traitee_par');
            $table->dropColumn(['motif', 'motif_refus', 'traitee_le']);
        });
        Schema::table('salles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('departement_id');
            $table->dropColumn(['type', 'etage', 'accessible_pmr']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('departement_id');
        });
        Schema::dropIfExists('departements');
    }
};
