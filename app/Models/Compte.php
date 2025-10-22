<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    use HasFactory;

    protected $table = 'comptes';
    protected $primaryKey = 'numero_compte';
    public $incrementing = false; // clé primaire non auto-incrément
    protected $keyType = 'string';

    protected $fillable = [
        'numero_compte',
        'titulaire',
        'type_compte',
        'solde',
        'statut',
        'email',
        'telephone',
        'adresse',
        'utilisateur_id'
    ];

    public function utilisateur() {
        return $this->belongsTo(Utilisateur::class);
    }

    public function transactions() {
        return $this->hasMany(Transaction::class, 'numero_compte', 'numero_compte');
    }
}

