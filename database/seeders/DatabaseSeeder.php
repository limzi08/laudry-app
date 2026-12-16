<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Laundry', 'email' => 'admin@laundry.test',
            'phone' => '081234567890', 'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Kasir Satu', 'email' => 'kasir@laundry.test',
            'phone' => '081234567891', 'role' => 'cashier',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Budi Pelanggan', 'email' => 'budi@laundry.test',
            'phone' => '081234567892', 'role' => 'customer',
            'password' => Hash::make('password'),
        ]);

        $services = [
            ['Cuci Kiloan',          7000, 'kg',  48],
            ['Cuci + Setrika',       9000, 'kg',  48],
            ['Setrika Saja',         5000, 'kg',  24],
            ['Express (6 jam)',     15000, 'kg',   6],
            ['Selimut / Bed Cover', 25000, 'pcs',  72],
        ];

        foreach ($services as [$name, $price, $unit, $hours]) {
            Service::create([
                'name' => $name, 'price' => $price,
                'unit' => $unit, 'est_duration_hours' => $hours,
            ]);
        }
    }
}