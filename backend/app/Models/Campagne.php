<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campagne extends Model
{
    protected $table = 'campagne';

    protected $primaryKey = 'id_campagne';

    public $timestamps = false;

    protected $fillable = ['statut_campagne', 'date_cloture', 'id_projet'];

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class, 'id_campagne');
    }

    // Propriétés calculées (non stockées, comme dans le dictionnaire de données)
    public function montantCollecte(): float
    {
        return (float) $this->contributions()->where('statut_contribution', 'confirmee')->sum('montant');
    }
}
