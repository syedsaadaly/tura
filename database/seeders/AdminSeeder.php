<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@turaapparel.com'],
            [
                'name'     => 'TURA Admin',
                'password' => Hash::make('admin@tura2024'),
            ]
        );
    }
}
