<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrganizationSeeder extends Seeder
{
    public function run()
    {
        DB::table('organizations')->insert([
            [
                'name' => 'ARTA – Anti-Red Tape Authority',
                'slug' => Str::slug('ARTA – Anti-Red Tape Authority'),
                'logo_path' => null,   
                'settings' => null,    
                'is_active' => 1,
                'is_public' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]
        ]);
    }
}
