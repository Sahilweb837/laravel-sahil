<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RealQuestionBankSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ScholarshipQuestionSeeder::class);
    }
}
