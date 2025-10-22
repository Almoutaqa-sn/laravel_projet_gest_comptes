<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeCompte extends Model
{
    use HasFactory;

    protected $table = 'type_compte';
    protected $fillable = ['code', 'libelle'];

    // Un type de compte peut être utilisé par plusieurs comptes
    public function comptes() {
        return $this->hasMany(Compte::class, 'type_compte');
    }
}

