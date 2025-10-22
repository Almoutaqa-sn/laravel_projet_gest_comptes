<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transactions')->insert([
            [
                'id_transaction' => 'TXN1001',
                'numero_compte' => 'CPT1001',
                'type_transaction' => 1,
                'montant' => 1000,
                'statut' => 1,
                'description' => 'Dépôt initial'
            ],
            [
                'id_transaction' => 'TXN1002',
                'numero_compte' => 'CPT1002',
                'type_transaction' => 2,
                'montant' => 500,
                'statut' => 1,
                'description' => 'Retrait initial'
            ],
            [
                'id_transaction' => 'TXN1003',
                'numero_compte' => 'CPT1003',
                'type_transaction' => 1,
                'montant' => 300,
                'statut' => 2,
                'description' => 'Dépôt en attente'
            ]
        ]);
    }
}
