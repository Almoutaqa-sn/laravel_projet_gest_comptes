<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatutTransactionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('statut_transaction')->insert([
            ['code' => 'COMPLETE', 'libelle' => 'Complète'],
            ['code' => 'EN_ATTENTE', 'libelle' => 'En attente'],
            ['code' => 'ANNULEE', 'libelle' => 'Annulée']
        ]);
    }
}
