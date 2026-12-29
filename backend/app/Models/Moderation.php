<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Moderation extends Model
{
    protected $table = 'moderation';

    protected $primaryKey = 'id_moderation';

    public $timestamps = false;

    protected $fillable = ['decision', 'commentaire_moderation', 'id_projet', 'id_admin'];

    public function admin()
    {
        return $this->belongsTo(Utilisateur::class, 'id_admin');
    }
}
