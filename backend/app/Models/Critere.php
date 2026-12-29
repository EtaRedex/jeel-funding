<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Critere extends Model
{
    protected $table = 'critere';

    protected $primaryKey = 'id_critere';

    public $timestamps = false;

    protected $fillable = ['libelle_critere', 'type_evaluation', 'points_max'];
}
