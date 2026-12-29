<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvenementCritique extends Model
{
    protected $table = 'evenement_critique';

    protected $primaryKey = 'id_evenement';

    public $timestamps = false;

    protected $fillable = ['type_evenement', 'date_evenement', 'empreinte_sha256', 'hash_transaction', 'numero_bloc', 'statut_enregistrement', 'id_projet', 'id_contribution', 'num_etape'];
}
