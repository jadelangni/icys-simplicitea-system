<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'name' => "Icy's Simplicitea - Oslob Main",
                'code' => 'OSL-MAIN',
                'address' => 'Main Street, Oslob, Cebu, Philippines',
                'phone' => '+63 32 123 4567',
                'email' => 'oslob@icysimplicitea.com',
                'manager_name' => 'Maria Santos',
                'is_active' => true,
                'settings' => json_encode([
                    'currency' => 'PHP',
                    'tax_rate' => 0.12,
                    'receipt_footer' => 'Thank you for visiting Icy\'s Simplicitea Oslob!',
                    'operating_hours' => '8:00 AM - 10:00 PM'
                ])
            ],
            [
                'name' => "Icy's Simplicitea - Santander Pob. Branch",
                'code' => 'BOH-001',
                'address' => 'Poblacion, Santander, Philippines',
                'phone' => '+63 38 234 5678',
                'email' => 'poblacion@icysimplicitea.com',
                'manager_name' => 'Juan Dela Cruz',
                'is_active' => true,
                'settings' => json_encode([
                    'currency' => 'PHP',
                    'tax_rate' => 0.12,
                    'receipt_footer' => 'Thank you for visiting Icy\'s Simplicitea Santander!',
                    'operating_hours' => '9:00 AM - 9:00 PM'
                ])
            ],
            [
                'name' => "Icy's Simplicitea - Looc Santander Branch",
                'code' => 'DUM-001',
                'address' => 'Looc, Santander, Philippines',
                'phone' => '+63 35 345 6789',
                'email' => 'looc@icysimplicitea.com',
                'manager_name' => 'Ana Reyes',
                'is_active' => true,
                'settings' => json_encode([
                    'currency' => 'PHP',
                    'tax_rate' => 0.12,
                    'receipt_footer' => 'Thank you for visiting Icy\'s Simplicitea Looc Santander!',
                    'operating_hours' => '8:30 AM - 9:30 PM'
                ])
            ]
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
