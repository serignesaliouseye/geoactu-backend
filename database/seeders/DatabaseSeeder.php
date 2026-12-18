<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@geoactu.sn',
            'password' => 'ChangeMoi123!',
            'role' => 'admin',
        ]);

        // Comptes de test (à supprimer avant la production)
        $roles = ['redacteur_en_chef', 'editeur', 'journaliste', 'moderateur'];

        foreach ($roles as $role) {
            User::create([
                'name' => ucfirst(str_replace('_', ' ', $role)),
                'email' => $role . '@geoactu.sn',
                'password' => 'ChangeMoi123!',
                'role' => $role,
            ]);
        }

        $this->call(CategorySeeder::class);
    }
}