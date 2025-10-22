<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TypeCompteSeeder::class,
            StatutCompteSeeder::class,
            TypeTransactionSeeder::class,
            StatutTransactionSeeder::class,
            UtilisateurSeeder::class,
            CompteSeeder::class,
            TransactionSeeder::class
        ]);
    }
}
