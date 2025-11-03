<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        $mainBranch = $branches->where('code', 'OSL-MAIN')->first();
        $boholBranch = $branches->where('code', 'BOH-001')->first();
        $dumagueteBranch = $branches->where('code', 'DUM-001')->first();

        // Owner
        $owner = User::create([
            'name' => 'Admin Owner',
            'email' => 'owner@icysimplicitea.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'branch_id' => $mainBranch->id,
            'is_active' => true,
        ]);
        $owner->assignRole('Owner');

        // Supervisors
        $supervisor1 = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria.santos@icysimplicitea.com',
            'email_verified_at' => now(),
            'password' => Hash::make('supervisor123'),
            'branch_id' => $mainBranch->id,
            'is_active' => true,
        ]);
        $supervisor1->assignRole('Supervisor');

        $supervisor2 = User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan.delacruz@icysimplicitea.com',
            'email_verified_at' => now(),
            'password' => Hash::make('supervisor123'),
            'branch_id' => $boholBranch->id,
            'is_active' => true,
        ]);
        $supervisor2->assignRole('Supervisor');

        $supervisor3 = User::create([
            'name' => 'Ana Reyes',
            'email' => 'ana.reyes@icysimplicitea.com',
            'email_verified_at' => now(),
            'password' => Hash::make('supervisor123'),
            'branch_id' => $dumagueteBranch->id,
            'is_active' => true,
        ]);
        $supervisor3->assignRole('Supervisor');

        // Cashiers
        $cashiers = [
            [
                'name' => 'John Mark Doe',
                'email' => 'john.doe@icysimplicitea.com',
                'branch_id' => $mainBranch->id,
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@icysimplicitea.com',
                'branch_id' => $mainBranch->id,
            ],
            [
                'name' => 'Pedro Garcia',
                'email' => 'pedro.garcia@icysimplicitea.com',
                'branch_id' => $boholBranch->id,
            ],
            [
                'name' => 'Lisa Wong',
                'email' => 'lisa.wong@icysimplicitea.com',
                'branch_id' => $boholBranch->id,
            ],
            [
                'name' => 'Miguel Torres',
                'email' => 'miguel.torres@icysimplicitea.com',
                'branch_id' => $dumagueteBranch->id,
            ],
            [
                'name' => 'Sarah Lim',
                'email' => 'sarah.lim@icysimplicitea.com',
                'branch_id' => $dumagueteBranch->id,
            ],
        ];

        foreach ($cashiers as $cashierData) {
            $cashier = User::create([
                'name' => $cashierData['name'],
                'email' => $cashierData['email'],
                'email_verified_at' => now(),
                'password' => Hash::make('cashier123'),
                'branch_id' => $cashierData['branch_id'],
                'is_active' => true,
            ]);
            $cashier->assignRole('Cashier');
        }
    }
}
