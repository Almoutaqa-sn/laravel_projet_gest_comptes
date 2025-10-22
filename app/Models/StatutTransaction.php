<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatutTransaction extends Model
{
    use HasFactory;

    protected $table = 'statut_transaction';
    protected $fillable = ['code', 'libelle'];

    // Un statut de transaction peut être attribué à plusieurs transactions
    public function transactions() {
        return $this->hasMany(Transaction::class, 'statut');
    }
}

