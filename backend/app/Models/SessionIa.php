<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionIa extends Model
{
    protected $table = 'session_ia';

    protected $primaryKey = 'id_session';

    public $timestamps = false;

    protected $fillable = ['type_session', 'id_utilisateur', 'id_projet'];

    public function messages()
    {
        return $this->hasMany(MessageIa::class, 'id_session')->orderBy('id_message');
    }

    public function plans()
    {
        return $this->hasMany(PlanGenere::class, 'id_session');
    }
}
