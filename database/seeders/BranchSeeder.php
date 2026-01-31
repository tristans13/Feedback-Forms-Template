<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BranchSeeder extends Seeder
{
    public function run()
    {
        DB::table('branches')->insert([
            [
                'organization_id' => 1,   // ARTA (from OrganizationSeeder)
                'name' => 'ARTA – Main Office',
                'slug' => Str::slug('ARTA – Main Office'),
                'location' => 'Manila, Philippines',
                'contact_info' => json_encode([
                    'email' => 'info@arta.gov.ph',
                    'phone' => '02-8888-ARTA'
                ]),
                'settings' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]
        ]);
    }
}
