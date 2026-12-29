<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contribution extends Model
{
    protected $table = 'contribution';

    protected $primaryKey = 'id_contribution';

    public $timestamps = false;

    protected $fillable = ['montant', 'statut_contribution', 'reference_transaction', 'numero_recu', 'id_contributeur', 'id_campagne'];

    protected $casts = ['montant' => 'float'];

    public function campagne()
    {
        return $this->belongsTo(Campagne::class, 'id_campagne');
    }

    public function contributeur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_contributeur');
    }
}
