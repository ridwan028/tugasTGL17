<?php

namespace Database\Seeders;
use Database\Factories\barangFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        barangFactory::new()->count(5)->create();
    }
}
