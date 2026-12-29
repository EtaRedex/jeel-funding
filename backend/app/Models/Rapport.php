<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    protected $table = 'rapport';

    protected $primaryKey = 'id_rapport';

    public $timestamps = false;

    protected $fillable = ['titre_rapport', 'contenu_rapport', 'id_projet', 'num_etape'];

    protected $casts = ['id_projet' => 'integer', 'num_etape' => 'integer'];

    public function documents()
    {
        return $this->hasMany(Document::class, 'id_rapport');
    }
}
