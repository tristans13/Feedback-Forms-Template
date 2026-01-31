<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicePointSeeder extends Seeder
{
    public function run()
    {
        DB::table('service_points')->insert([
            [
                'branch_id' => 1,
                'parent_id' => null,
                'type' => 'counter', 
                'name' => 'ARTA Public Assistance Desk',
                'location' => 'ARTA Central Office',
                'ticket_prefix' => 'ARTA',
                'allows_feedback' => 1,
                'allows_transactions' => 0,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
