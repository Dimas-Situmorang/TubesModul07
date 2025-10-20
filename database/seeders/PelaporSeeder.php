<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PelaporSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Inisialisasi Faker dengan data berbahasa Indonesia
        $faker = Faker::create('id_ID');

        // Loop untuk membuat 15 data dummy
        for ($i = 1; $i <= 15; $i++) {
            DB::table('pelapor')->insert([
                'nama_pelapor' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'no_telp' => $faker->phoneNumber,
                'alamat' => $faker->address,
                'isi_laporan' => $faker->paragraph(3), // Membuat laporan 3 kalimat
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}