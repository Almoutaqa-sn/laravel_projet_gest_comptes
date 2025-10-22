<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeTransaction extends Model
{
    use HasFactory;

    protected $table = 'type_transaction';
    protected $fillable = ['code', 'libelle'];

    // Un type de transaction peut être utilisé par plusieurs transactions
    public function transactions() {
        return $this->hasMany(Transaction::class, 'type_transaction');
    }
}
