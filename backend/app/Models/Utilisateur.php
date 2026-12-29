<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $table = 'utilisateur';

    protected $primaryKey = 'id_utilisateur';

    public $timestamps = false;

    protected $authPasswordName = 'mot_de_passe';

    protected $rememberTokenName = '';

    // statut_compte n'est pas "fillable" : seul l'admin le change.
    protected $fillable = ['nom', 'prenom', 'email', 'mot_de_passe', 'telephone', 'ville', 'type_profil', 'organisation', 'biographie'];

    protected $hidden = ['mot_de_passe'];

    protected $casts = ['mot_de_passe' => 'hashed'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'utilisateur_role', 'id_utilisateur', 'id_role')->withPivot('date_attribution');
    }

    public function projets()
    {
        return $this->hasMany(Projet::class, 'id_porteur');
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class, 'id_contributeur');
    }

    public function aRole(string ...$libelles): bool
    {
        return $this->roles->pluck('libelle_role')->intersect($libelles)->isNotEmpty();
    }
}
