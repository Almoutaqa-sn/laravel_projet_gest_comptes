<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('comptes')->insert([
            [
                'numero_compte' => 'CPT1001',
                'titulaire' => 'Admin Admin',
                'type_compte' => 1,
                'solde' => 10000,
                'statut' => 1,
                'email' => 'admin@mail.com',
                'telephone' => '770000001',
                'adresse' => 'Dakar',
                'utilisateur_id' => 1
            ],
            [
                'numero_compte' => 'CPT1002',
                'titulaire' => 'User One',
                'type_compte' => 2,
                'solde' => 5000,
                'statut' => 1,
                'email' => 'user1@mail.com',
                'telephone' => '770000002',
                'adresse' => 'Dakar',
                'utilisateur_id' => 2
            ],
            [
                'numero_compte' => 'CPT1003',
                'titulaire' => 'User Two',
                'type_compte' => 1,
                'solde' => 2000,
                'statut' => 2,
                'email' => 'user2@mail.com',
                'telephone' => '770000003',
                'adresse' => 'Dakar',
                'utilisateur_id' => 3
            ]
        ]);
    }
}
