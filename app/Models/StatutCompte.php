<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatutCompte extends Model
{
    use HasFactory;

    protected $table = 'statut_compte';
    protected $fillable = ['code', 'libelle'];

    // Un statut de compte peut être attribué à plusieurs comptes
    public function comptes() {
        return $this->hasMany(Compte::class, 'statut');
    }
}

