<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultatCritere extends Model
{
    protected $table = 'resultat_critere';

    protected $primaryKey = 'id_evaluation';

    public $timestamps = false;

    protected $fillable = ['id_evaluation', 'id_critere', 'points_obtenus', 'explication', 'recommandation'];

    public function critere()
    {
        return $this->belongsTo(Critere::class, 'id_critere');
    }

    public $incrementing = false;
}
