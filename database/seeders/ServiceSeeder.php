<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'service_name' => 'Ganti Oli Mesin',
                'description' => 'Penggantian oli mesin dengan oli berkualitas tinggi',
                'price' => 150000,
                'duration' => 30,
                'is_active' => true
            ],
            [
                'service_name' => 'Service Berkala',
                'description' => 'Servis berkala lengkap termasuk pengecekan semua komponen',
                'price' => 350000,
                'duration' => 90,
                'is_active' => true
            ],
            [
                'service_name' => 'Ganti Kampas Rem',
                'description' => 'Penggantian kampas rem depan dan belakang',
                'price' => 200000,
                'duration' => 45,
                'is_active' => true
            ],
            [
                'service_name' => 'Tune Up Mesin',
                'description' => 'Tune up mesin untuk performa maksimal',
                'price' => 250000,
                'duration' => 60,
                'is_active' => true
            ],
            [
                'service_name' => 'Ganti Ban',
                'description' => 'Penggantian ban depan dan belakang',
                'price' => 400000,
                'duration' => 45,
                'is_active' => true
            ],
            [
                'service_name' => 'Service AC',
                'description' => 'Servis AC termasuk isi freon dan pembersihan',
                'price' => 300000,
                'duration' => 60,
                'is_active' => true
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}