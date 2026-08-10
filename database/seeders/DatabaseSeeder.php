<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Global Super Admin ───────────────────────────────────────────
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@visiondouble.org',
            'password' => Hash::make('VD@SuperAdmin2025!'),
            'role' => 'superadmin',
        ]);

        // ── Groups, Churches, and one Church Admin login per church ──────
        // (from LIST_OF_CHURCHES.xlsx — see database/seeders/ChurchesSeeder.php)
        $this->call([
            ChurchesSeeder::class,
        ]);
    }
}