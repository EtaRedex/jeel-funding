<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\ContributionController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\EtapeController;
use App\Http\Controllers\Api\EvaluationController;
use App\Http\Controllers\Api\IaController;
use App\Http\Controllers\Api\ProjetController;
use App\Http\Controllers\Api\RapportController;
use App\Http\Controllers\Api\SuggestionController;
use App\Http\Controllers\Api\TraceController;
use App\Http\Controllers\Api\UtilisateurController;
use Illuminate\Support\Facades\Route;

Route::pattern('num', '[0-9]+');
foreach (['projet', 'categorie', 'rapport', 'document', 'contribution', 'suggestion', 'evenement', 'session', 'plan', 'utilisateur'] as $param) {
    Route::pattern($param, '[0-9]+');
}

// ---------- Public ----------
Route::middleware('throttle:auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->name('register');
    Route::post('login', [AuthController::class, 'login'])->name('login');
});
Route::get('categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('categories/{categorie}', [CategorieController::class, 'show'])->name('categories.show');
Route::get('projets', [ProjetController::class, 'index'])->name('projets.index');
Route::get('projets/{projet}', [ProjetController::class, 'show'])->name('projets.show');
Route::get('projets/{projet}/etapes', [EtapeController::class, 'index'])->name('etapes.index');
Route::get('projets/{projet}/etapes/{num}', [EtapeController::class, 'show'])->name('etapes.show');
Route::get('projets/{projet}/rapports', [RapportController::class, 'index'])->name('rapports.index');
Route::get('rapports/{rapport}', [RapportController::class, 'show'])->name('rapports.show');
Route::get('projets/{projet}/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('documents/{document}', [DocumentController::class, 'download'])->name('documents.download');
Route::get('documents/{document}/verifier', [DocumentController::class, 'verifier'])->name('documents.verifier');
Route::get('projets/{projet}/suggestions', [SuggestionController::class, 'index'])->name('suggestions.index');
Route::get('suggestions/{suggestion}', [SuggestionController::class, 'show'])->name('suggestions.show');
Route::get('projets/{projet}/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
Route::get('projets/{projet}/historique', [ProjetController::class, 'historique'])->name('projets.historique');
Route::get('projets/{projet}/evenements', [TraceController::class, 'index'])->name('evenements.index');
Route::get('evenements/{evenement}/verifier', [TraceController::class, 'verifier'])->name('evenements.verifier');

// ---------- Utilisateur connecté (Authorization: Bearer <token>) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('me', [AuthController::class, 'me'])->name('me.show');
    Route::match(['put', 'patch'], 'me', [AuthController::class, 'update'])->name('me.update');
    Route::delete('me', [AuthController::class, 'destroy'])->name('me.destroy');

    // Porteur de projet
    Route::middleware('role:porteur')->group(function () {
        Route::get('mes-projets', [ProjetController::class, 'mine'])->name('projets.mine');
        Route::post('projets', [ProjetController::class, 'store'])->name('projets.store');
    });
    Route::match(['put', 'patch'], 'projets/{projet}', [ProjetController::class, 'update'])->name('projets.update');
    Route::delete('projets/{projet}', [ProjetController::class, 'destroy'])->name('projets.destroy');
    Route::post('projets/{projet}/soumettre', [ProjetController::class, 'soumettre'])->name('projets.soumettre');

    Route::post('projets/{projet}/etapes', [EtapeController::class, 'store'])->name('etapes.store');
    Route::match(['put', 'patch'], 'projets/{projet}/etapes/{num}', [EtapeController::class, 'update'])->name('etapes.update');
    Route::delete('projets/{projet}/etapes/{num}', [EtapeController::class, 'destroy'])->name('etapes.destroy');

    Route::post('projets/{projet}/rapports', [RapportController::class, 'store'])->name('rapports.store');
    Route::match(['put', 'patch'], 'rapports/{rapport}', [RapportController::class, 'update'])->name('rapports.update');
    Route::delete('rapports/{rapport}', [RapportController::class, 'destroy'])->name('rapports.destroy');

    Route::post('projets/{projet}/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::match(['put', 'patch'], 'documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::post('projets/{projet}/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');

    // Contributeur
    Route::middleware('role:contributeur')->group(function () {
        Route::post('projets/{projet}/contributions', [ContributionController::class, 'store'])->name('contributions.store');
        Route::post('projets/{projet}/suggestions', [SuggestionController::class, 'store'])->name('suggestions.store');
    });
    Route::get('contributions', [ContributionController::class, 'index'])->name('contributions.index');
    Route::get('contributions/{contribution}', [ContributionController::class, 'show'])->name('contributions.show');
    Route::post('contributions/{contribution}/confirmer', [ContributionController::class, 'confirmer'])->name('contributions.confirmer');
    Route::delete('contributions/{contribution}', [ContributionController::class, 'destroy'])->name('contributions.destroy');
    Route::get('contributions/{contribution}/recu', [ContributionController::class, 'recu'])->name('contributions.recu');

    Route::match(['put', 'patch'], 'suggestions/{suggestion}', [SuggestionController::class, 'update'])->name('suggestions.update');
    Route::delete('suggestions/{suggestion}', [SuggestionController::class, 'destroy'])->name('suggestions.destroy');
    Route::post('suggestions/{suggestion}/repondre', [SuggestionController::class, 'repondre'])->name('suggestions.repondre');

    // IA
    Route::get('ia/sessions', [IaController::class, 'index'])->name('ia.sessions.index');
    Route::post('ia/sessions', [IaController::class, 'store'])->name('ia.sessions.store');
    Route::get('ia/sessions/{session}', [IaController::class, 'show'])->name('ia.sessions.show');
    Route::delete('ia/sessions/{session}', [IaController::class, 'destroy'])->name('ia.sessions.destroy');
    Route::middleware('throttle:ia')->group(function () {
        Route::post('ia/sessions/{session}/messages', [IaController::class, 'message'])->name('ia.messages.store');
        Route::post('ia/sessions/{session}/plan', [IaController::class, 'generer'])->name('ia.plans.store');
    });
    Route::match(['put', 'patch'], 'ia/plans/{plan}', [IaController::class, 'modifierPlan'])->name('ia.plans.update');
    Route::post('ia/plans/{plan}/valider', [IaController::class, 'validerPlan'])->name('ia.plans.valider');

    // ---------- Administrateur ----------
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('projets', [AdminController::class, 'projets'])->name('admin.projets.index');
        Route::post('projets/{projet}/moderer', [AdminController::class, 'moderer'])->name('admin.projets.moderer');
        Route::post('projets/{projet}/etapes/{num}/valider', [EtapeController::class, 'valider'])->name('admin.etapes.valider');
        Route::get('utilisateurs', [UtilisateurController::class, 'index'])->name('admin.utilisateurs.index');
        Route::get('utilisateurs/{utilisateur}', [UtilisateurController::class, 'show'])->name('admin.utilisateurs.show');
        Route::patch('utilisateurs/{utilisateur}', [UtilisateurController::class, 'update'])->name('admin.utilisateurs.update');
        Route::get('statistiques', [AdminController::class, 'statistiques'])->name('admin.statistiques');
        Route::post('categories', [CategorieController::class, 'store'])->name('admin.categories.store');
        Route::match(['put', 'patch'], 'categories/{categorie}', [CategorieController::class, 'update'])->name('admin.categories.update');
        Route::delete('categories/{categorie}', [CategorieController::class, 'destroy'])->name('admin.categories.destroy');
    });
});
