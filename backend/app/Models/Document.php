<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $table = 'document';

    protected $primaryKey = 'id_document';

    public $timestamps = false;

    protected $fillable = ['nom_fichier', 'type_document', 'chemin_fichier', 'empreinte_sha256', 'id_projet', 'id_rapport'];

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'id_projet');
    }

    protected $hidden = ['chemin_fichier'];
}
