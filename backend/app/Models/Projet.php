<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    use HasFactory;

    protected $table = 'projet';

    protected $primaryKey = 'id_projet';

    public $timestamps = false;

    protected $fillable = ['titre', 'description', 'localisation', 'budget_previsionnel', 'objectif_financier', 'date_limite', 'id_categorie'];

    protected $casts = ['budget_previsionnel' => 'float', 'objectif_financier' => 'float', 'date_limite' => 'date:Y-m-d', 'id_porteur' => 'integer'];

    public function porteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_porteur');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }

    public function campagne()
    {
        return $this->hasOne(Campagne::class, 'id_projet');
    }

    public function etapes()
    {
        return $this->hasMany(Etape::class, 'id_projet')->orderBy('num_etape');
    }

    public function rapports()
    {
        return $this->hasMany(Rapport::class, 'id_projet');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'id_projet');
    }

    public function suggestions()
    {
        return $this->hasMany(Suggestion::class, 'id_projet');
    }

    public function moderations()
    {
        return $this->hasMany(Moderation::class, 'id_projet');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'id_projet');
    }

    public function evenements()
    {
        return $this->hasMany(EvenementCritique::class, 'id_projet');
    }

    public function historiques()
    {
        return $this->hasMany(HistoriqueModification::class, 'id_projet');
    }

    // Public : seul un projet validé est visible de tous.
    public function estVisiblePar(?Utilisateur $u): bool
    {
        return $this->statut_projet === 'valide' || ($u && ($u->id_utilisateur === $this->id_porteur || $u->aRole('admin')));
    }
}
