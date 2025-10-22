<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypeCompteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('type_compte')->insert([
            ['code' => 'EPARGNE', 'libelle' => 'Compte Epargne'],
            ['code' => 'CHEQUE', 'libelle' => 'Compte Chèque'],
            ['code' => 'DEPOT', 'libelle' => 'Compte Dépôt']
        ]);
    }
}
