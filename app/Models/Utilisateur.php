<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    protected $table = 'utilisateurs';
    protected $fillable = [
        'identifiant',
        'mot_de_passe',
        'role'
    ];

    // Un utilisateur peut gérer plusieurs comptes
    public function comptes() {
        return $this->hasMany(Compte::class);
    }
}

