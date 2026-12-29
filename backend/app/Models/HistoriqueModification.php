<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueModification extends Model
{
    protected $table = 'historique_modification';

    protected $primaryKey = 'id_historique';

    public $timestamps = false;

    protected $fillable = ['champ_modifie', 'ancienne_valeur', 'nouvelle_valeur', 'date_modification', 'id_projet', 'id_utilisateur'];
}
