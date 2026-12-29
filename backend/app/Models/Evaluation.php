<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $table = 'evaluation';

    protected $primaryKey = 'id_evaluation';

    public $timestamps = false;

    protected $fillable = ['type_evaluation', 'synthese', 'id_projet'];

    public function resultats()
    {
        return $this->hasMany(ResultatCritere::class, 'id_evaluation');
    }
}
