<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('user_types')->insert([
            [
                'user_type_name' => 'Organizer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_type_name' => 'Participant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
