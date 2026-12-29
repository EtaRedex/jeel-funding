<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Bloc 1 : utilisateurs, projets, campagnes, contributions (MLD du rapport)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateur', function (Blueprint $t) {
            $t->increments('id_utilisateur');
            $t->string('nom', 50);
            $t->string('prenom', 50);
            $t->string('email', 100)->unique();
            $t->string('mot_de_passe', 255);
            $t->string('telephone', 20)->nullable();
            $t->string('ville', 50)->nullable();
            $t->string('type_profil', 30)->nullable();
            $t->string('organisation', 100)->nullable();
            $t->text('biographie')->nullable();
            $t->dateTime('date_inscription')->useCurrent();
            $t->enum('statut_compte', ['actif', 'suspendu'])->default('actif');
        });

        Schema::create('role', function (Blueprint $t) {
            $t->increments('id_role');
            $t->string('libelle_role', 30)->unique();
        });

        Schema::create('utilisateur_role', function (Blueprint $t) {
            $t->unsignedInteger('id_utilisateur');
            $t->unsignedInteger('id_role');
            $t->dateTime('date_attribution')->useCurrent();
            $t->primary(['id_utilisateur', 'id_role']);
            $t->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur')->cascadeOnDelete();
            $t->foreign('id_role')->references('id_role')->on('role')->cascadeOnDelete();
        });

        Schema::create('categorie', function (Blueprint $t) {
            $t->increments('id_categorie');
            $t->string('nom_categorie', 50)->unique();
            $t->string('description_categorie', 255)->nullable();
        });

        // description, budget, objectif et date limite : NULL autorisé pour un brouillon
        Schema::create('projet', function (Blueprint $t) {
            $t->increments('id_projet');
            $t->string('titre', 150);
            $t->text('description')->nullable();
            $t->string('localisation', 100)->nullable();
            $t->decimal('budget_previsionnel', 12, 2)->nullable();
            $t->decimal('objectif_financier', 12, 2)->nullable();
            $t->date('date_limite')->nullable();
            $t->enum('statut_projet', ['brouillon', 'soumis', 'valide', 'rejete'])->default('brouillon');
            $t->dateTime('date_creation')->useCurrent();
            $t->unsignedInteger('id_porteur');
            $t->unsignedInteger('id_categorie');
            $t->foreign('id_porteur')->references('id_utilisateur')->on('utilisateur');
            $t->foreign('id_categorie')->references('id_categorie')->on('categorie');
        });

        Schema::create('moderation', function (Blueprint $t) {
            $t->increments('id_moderation');
            $t->enum('decision', ['valide', 'rejete']);
            $t->text('commentaire_moderation')->nullable();
            $t->dateTime('date_decision')->useCurrent();
            $t->unsignedInteger('id_projet');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_projet')->references('id_projet')->on('projet');
            $t->foreign('id_admin')->references('id_utilisateur')->on('utilisateur');
        });

        Schema::create('campagne', function (Blueprint $t) {
            $t->increments('id_campagne');
            $t->dateTime('date_publication')->useCurrent();
            $t->dateTime('date_cloture')->nullable();
            $t->enum('statut_campagne', ['en_attente', 'active', 'reussie', 'echouee'])->default('en_attente');
            $t->unsignedInteger('id_projet')->unique(); // au plus une campagne par projet
            $t->foreign('id_projet')->references('id_projet')->on('projet');
        });

        Schema::create('contribution', function (Blueprint $t) {
            $t->increments('id_contribution');
            $t->decimal('montant', 12, 2);
            $t->dateTime('date_contribution')->useCurrent();
            $t->enum('statut_contribution', ['simulee', 'confirmee', 'annulee'])->default('simulee');
            $t->string('reference_transaction', 50)->unique(); // anti-doublon
            $t->string('numero_recu', 30)->nullable()->unique();
            $t->unsignedInteger('id_contributeur');
            $t->unsignedInteger('id_campagne');
            $t->foreign('id_contributeur')->references('id_utilisateur')->on('utilisateur');
            $t->foreign('id_campagne')->references('id_campagne')->on('campagne');
        });
    }

    public function down(): void
    {
        foreach (['contribution', 'campagne', 'moderation', 'projet', 'categorie', 'utilisateur_role', 'role', 'utilisateur'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
