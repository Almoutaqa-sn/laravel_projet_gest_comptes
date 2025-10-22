<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatutCompteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('statut_compte')->insert([
            ['code' => 'ACTIF', 'libelle' => 'Actif'],
            ['code' => 'INACTIF', 'libelle' => 'Inactif'],
            ['code' => 'EN_ATTENTE', 'libelle' => 'En attente']
        ]);
    }
}
