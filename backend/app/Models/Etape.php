<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etape extends Model
{
    protected $table = 'etape';

    protected $primaryKey = 'num_etape';

    public $timestamps = false;

    protected $fillable = ['id_projet', 'num_etape', 'titre_etape', 'description_etape', 'budget_etape', 'date_prevue', 'statut_etape'];

    protected $casts = ['id_projet' => 'integer', 'num_etape' => 'integer', 'budget_etape' => 'float', 'date_prevue' => 'date:Y-m-d'];

    public $incrementing = false;

    // Clé primaire composée (id_projet, num_etape) : Eloquent doit filtrer sur les deux.
    protected function setKeysForSaveQuery($query)
    {
        return $query->where('id_projet', $this->id_projet)->where('num_etape', $this->num_etape);
    }

    protected function performDeleteOnModel()
    {
        $this->setKeysForSaveQuery($this->newModelQuery())->delete();
        $this->exists = false;
    }

    public function rapports()
    {
        return Rapport::where('id_projet', $this->id_projet)->where('num_etape', $this->num_etape);
    }
}
