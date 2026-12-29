<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    protected $table = 'suggestion';

    protected $primaryKey = 'id_suggestion';

    public $timestamps = false;

    protected $fillable = ['type_suggestion', 'contenu_suggestion', 'statut_suggestion', 'date_reponse', 'id_auteur', 'id_projet'];

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }

    public function auteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_auteur');
    }
}
