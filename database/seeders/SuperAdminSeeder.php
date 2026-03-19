<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Class SuperAdminSeeder
 *
 * Provisions the inaugural SuperAdmin entity necessary to establish the 
 * top-level organizational invitation workflow upon deployment.
 */
class SuperAdminSeeder extends Seeder
{
    /**
     * Execute the system seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Establish the primary global supervisor without a company tie.
        User::create([
            'name'       => 'Super Admin',
            'email'      => 'superadmin@example.com',
            'password'   => Hash::make('password'),
            'role'       => 'superadmin',
        ]);
    }
}
