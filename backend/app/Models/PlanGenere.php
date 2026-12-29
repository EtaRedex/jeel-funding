<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanGenere extends Model
{
    protected $table = 'plan_genere';

    protected $primaryKey = 'id_plan';

    public $timestamps = false;

    protected $fillable = ['contenu_plan', 'statut_plan', 'date_validation', 'id_session'];

    public function session()
    {
        return $this->belongsTo(SessionIa::class, 'id_session');
    }
}
