<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';
    protected $primaryKey = 'id_transaction';
    public $incrementing = false; // Clé primaire non auto-incrément
    protected $keyType = 'string';

    protected $fillable = [
        'id_transaction',
        'numero_compte',
        'type_transaction',
        'montant',
        'date_transaction',
        'statut',
        'description'
    ];

    // Une transaction appartient à un compte
    public function compte() {
        return $this->belongsTo(Compte::class, 'numero_compte', 'numero_compte');
    }

    // Relations avec les types et statuts
    public function type() {
        return $this->belongsTo(TypeTransaction::class, 'type_transaction');
    }

    public function statutTransaction() {
        return $this->belongsTo(StatutTransaction::class, 'statut');
    }
}
