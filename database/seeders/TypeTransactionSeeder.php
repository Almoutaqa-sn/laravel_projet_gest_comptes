<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypeTransactionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('type_transaction')->insert([
            ['code' => 'DEPOT', 'libelle' => 'Dépôt'],
            ['code' => 'RETRAIT', 'libelle' => 'Retrait']
        ]);
    }
}
