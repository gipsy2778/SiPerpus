<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menggunakan locale Indonesia agar nama yang muncul terasa lokal
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 50; $i++) {
            // Aturan NPM: kode jurusan (55201) | angkatan (21-25) | urutan (001-050)
            $angkatan = $faker->numberBetween(21, 25);
            $urutan = str_pad($i, 3, '0', STR_PAD_LEFT); // Menghasilkan 001, 002, dst
            $npm = "55201" . $angkatan . $urutan;

            DB::table('users')->insert([
                'npm' => (int)$npm,
                'username' => $faker->userName,
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'email_verified_at' => now(),
                'password' => Hash::make('password'), // Password default: password
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}