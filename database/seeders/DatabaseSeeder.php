<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@salon.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        // Sample services
        $services = [
            ['name' => 'Manicure',       'price' => 15.00, 'duration' => '30 mins', 'description' => 'Classic manicure with nail shaping and polish.'],
            ['name' => 'Pedicure',        'price' => 20.00, 'duration' => '45 mins', 'description' => 'Relaxing pedicure with foot soak and polish.'],
            ['name' => 'Gel Polish',      'price' => 25.00, 'duration' => '45 mins', 'description' => 'Long-lasting gel polish application.'],
            ['name' => 'Nail Extension', 'price' => 40.00, 'duration' => '1 hour',  'description' => 'Full nail extension set with acrylic or gel.'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}
