<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            // Jawa
            ['name' => 'Jakarta', 'province' => 'DKI Jakarta'],
            ['name' => 'Bogor', 'province' => 'Jawa Barat'],
            ['name' => 'Depok', 'province' => 'Jawa Barat'],
            ['name' => 'Tangerang', 'province' => 'Banten'],
            ['name' => 'Bekasi', 'province' => 'Jawa Barat'],
            ['name' => 'Bandung', 'province' => 'Jawa Barat'],
            ['name' => 'Semarang', 'province' => 'Jawa Tengah'],
            ['name' => 'Yogyakarta', 'province' => 'DI Yogyakarta'],
            ['name' => 'Surabaya', 'province' => 'Jawa Timur'],
            ['name' => 'Malang', 'province' => 'Jawa Timur'],

            // Sumatera
            ['name' => 'Medan', 'province' => 'Sumatera Utara'],
            ['name' => 'Padang', 'province' => 'Sumatera Barat'],
            ['name' => 'Palembang', 'province' => 'Sumatera Selatan'],
            ['name' => 'Pekanbaru', 'province' => 'Riau'],
            ['name' => 'Banda Aceh', 'province' => 'Aceh'],
            ['name' => 'Lampung', 'province' => 'Lampung'],

            // Kalimantan
            ['name' => 'Pontianak', 'province' => 'Kalimantan Barat'],
            ['name' => 'Banjarmasin', 'province' => 'Kalimantan Selatan'],
            ['name' => 'Balikpapan', 'province' => 'Kalimantan Timur'],

            // Sulawesi
            ['name' => 'Makassar', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Manado', 'province' => 'Sulawesi Utara'],
            ['name' => 'Palu', 'province' => 'Sulawesi Tengah'],

            // Bali & Nusa Tenggara
            ['name' => 'Denpasar', 'province' => 'Bali'],
            ['name' => 'Mataram', 'province' => 'Nusa Tenggara Barat'],

            // Maluku & Papua
            ['name' => 'Ambon', 'province' => 'Maluku'],
            ['name' => 'Jayapura', 'province' => 'Papua'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(['name' => $city['name']], $city);
        }
    }
}
