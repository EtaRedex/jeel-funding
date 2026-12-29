<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Blocs 2 et 3 : suivi d'impact, communauté, IA, blockchain, historique
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etape', function (Blueprint $t) {
            $t->unsignedInteger('id_projet');
            $t->unsignedInteger('num_etape'); // numéroté à partir de 1 dans chaque projet
            $t->string('titre_etape', 150);
            $t->text('description_etape')->nullable();
            $t->decimal('budget_etape', 12, 2)->nullable();
            $t->date('date_prevue')->nullable();
            $t->enum('statut_etape', ['prevue', 'en_cours', 'validee'])->default('prevue');
            $t->primary(['id_projet', 'num_etape']);
            $t->foreign('id_projet')->references('id_projet')->on('projet')->cascadeOnDelete();
        });

        Schema::create('rapport', function (Blueprint $t) {
            $t->increments('id_rapport');
            $t->string('titre_rapport', 150);
            $t->text('contenu_rapport');
            $t->dateTime('date_publication')->useCurrent();
            $t->unsignedInteger('id_projet');
            $t->unsignedInteger('num_etape');
            $t->foreign(['id_projet', 'num_etape'])->references(['id_projet', 'num_etape'])->on('etape');
        });

        Schema::create('document', function (Blueprint $t) {
            $t->increments('id_document');
            $t->string('nom_fichier', 150);
            $t->enum('type_document', ['justificatif_budget', 'justificatif_identite', 'photo', 'autre']);
            $t->string('chemin_fichier', 255);
            $t->char('empreinte_sha256', 64);
            $t->dateTime('date_depot')->useCurrent();
            $t->unsignedInteger('id_projet');
            $t->unsignedInteger('id_rapport')->nullable();
            $t->foreign('id_projet')->references('id_projet')->on('projet');
            $t->foreign('id_rapport')->references('id_rapport')->on('rapport');
        });

        Schema::create('suggestion', function (Blueprint $t) {
            $t->increments('id_suggestion');
            $t->enum('type_suggestion', ['amelioration', 'objectif_complementaire', 'autre']);
            $t->text('contenu_suggestion');
            $t->dateTime('date_suggestion')->useCurrent();
            $t->enum('statut_suggestion', ['en_attente', 'acceptee', 'refusee'])->default('en_attente');
            $t->dateTime('date_reponse')->nullable();
            $t->unsignedInteger('id_auteur');
            $t->unsignedInteger('id_projet');
            $t->foreign('id_auteur')->references('id_utilisateur')->on('utilisateur');
            $t->foreign('id_projet')->references('id_projet')->on('projet');
        });

        Schema::create('session_ia', function (Blueprint $t) {
            $t->increments('id_session');
            $t->enum('type_session', ['assistant', 'chatbot']);
            $t->dateTime('date_debut')->useCurrent();
            $t->unsignedInteger('id_utilisateur');
            $t->unsignedInteger('id_projet')->nullable();
            $t->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
            $t->foreign('id_projet')->references('id_projet')->on('projet')->nullOnDelete();
        });

        Schema::create('message_ia', function (Blueprint $t) {
            $t->increments('id_message');
            $t->enum('emetteur', ['utilisateur', 'assistant']);
            $t->text('contenu_message');
            $t->dateTime('date_envoi')->useCurrent();
            $t->unsignedInteger('id_session');
            $t->foreign('id_session')->references('id_session')->on('session_ia')->cascadeOnDelete();
        });

        Schema::create('plan_genere', function (Blueprint $t) {
            $t->increments('id_plan');
            $t->text('contenu_plan');
            $t->enum('statut_plan', ['brouillon', 'modifie', 'valide'])->default('brouillon');
            $t->dateTime('date_generation')->useCurrent();
            $t->dateTime('date_validation')->nullable();
            $t->unsignedInteger('id_session');
            $t->foreign('id_session')->references('id_session')->on('session_ia')->cascadeOnDelete();
        });

        Schema::create('evaluation', function (Blueprint $t) {
            $t->increments('id_evaluation');
            $t->enum('type_evaluation', ['faisabilite', 'transparence']);
            $t->dateTime('date_evaluation')->useCurrent();
            $t->text('synthese')->nullable();
            $t->unsignedInteger('id_projet');
            $t->foreign('id_projet')->references('id_projet')->on('projet');
        });

        Schema::create('critere', function (Blueprint $t) {
            $t->increments('id_critere');
            $t->string('libelle_critere', 100);
            $t->enum('type_evaluation', ['faisabilite', 'transparence']);
            $t->unsignedInteger('points_max');
        });

        Schema::create('resultat_critere', function (Blueprint $t) {
            $t->unsignedInteger('id_evaluation');
            $t->unsignedInteger('id_critere');
            $t->unsignedInteger('points_obtenus');
            $t->text('explication')->nullable();
            $t->text('recommandation')->nullable();
            $t->primary(['id_evaluation', 'id_critere']);
            $t->foreign('id_evaluation')->references('id_evaluation')->on('evaluation')->cascadeOnDelete();
            $t->foreign('id_critere')->references('id_critere')->on('critere');
        });

        Schema::create('evenement_critique', function (Blueprint $t) {
            $t->increments('id_evenement');
            $t->enum('type_evenement', ['validation_projet', 'contribution_confirmee', 'modification_importante', 'validation_etape', 'cloture_campagne']);
            $t->dateTime('date_evenement')->useCurrent();
            $t->char('empreinte_sha256', 64);
            $t->string('hash_transaction', 66)->nullable();
            $t->unsignedBigInteger('numero_bloc')->nullable();
            $t->enum('statut_enregistrement', ['en_attente', 'enregistre', 'echec'])->default('en_attente');
            $t->unsignedInteger('id_projet');
            $t->unsignedInteger('id_contribution')->nullable();
            $t->unsignedInteger('num_etape')->nullable();
            $t->foreign('id_projet')->references('id_projet')->on('projet');
            $t->foreign('id_contribution')->references('id_contribution')->on('contribution');
            $t->foreign(['id_projet', 'num_etape'])->references(['id_projet', 'num_etape'])->on('etape');
        });

        Schema::create('historique_modification', function (Blueprint $t) {
            $t->increments('id_historique');
            $t->string('champ_modifie', 50);
            $t->text('ancienne_valeur')->nullable();
            $t->text('nouvelle_valeur')->nullable();
            $t->dateTime('date_modification')->useCurrent();
            $t->unsignedInteger('id_projet');
            $t->unsignedInteger('id_utilisateur');
            $t->foreign('id_projet')->references('id_projet')->on('projet');
            $t->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
        });
    }

    public function down(): void
    {
        foreach (['historique_modification', 'evenement_critique', 'resultat_critere', 'critere', 'evaluation', 'plan_genere', 'message_ia', 'session_ia', 'suggestion', 'document', 'rapport', 'etape'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
