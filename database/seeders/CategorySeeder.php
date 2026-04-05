<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Informatika',
            'Teknik Sipil',
            'Teknik Mesin',
            'Teknik Industri',
            'Teknik Elektro',
            'Sains',
            'Matematika',
            'Umum'
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->insert([
                'category' => $cat,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}