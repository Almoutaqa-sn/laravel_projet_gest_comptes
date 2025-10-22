<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('utilisateurs')->insert([
            ['identifiant' => 'admin', 'mot_de_passe' => Hash::make('admin123'), 'role' => 'ADMIN'],
            ['identifiant' => 'user1', 'mot_de_passe' => Hash::make('user123'), 'role' => 'USER'],
            ['identifiant' => 'user2', 'mot_de_passe' => Hash::make('user123'), 'role' => 'USER']
        ]);
    }
}
