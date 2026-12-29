<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageIa extends Model
{
    protected $table = 'message_ia';

    protected $primaryKey = 'id_message';

    public $timestamps = false;

    protected $fillable = ['emetteur', 'contenu_message', 'id_session'];
}
