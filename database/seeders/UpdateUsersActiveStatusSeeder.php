<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateUsersActiveStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->update(['is_active' => true]);
    }
}
