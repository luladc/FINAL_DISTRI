<?php

namespace Database\Seeders;

use App\Models\Despacho;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DespachoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Despacho::factory(10)->create();  
    }
}
