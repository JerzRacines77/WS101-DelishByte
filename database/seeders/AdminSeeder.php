<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_SEED_PASSWORD');

        if (! $password) {
            $this->command->error('Set ADMIN_SEED_PASSWORD in .env first, then run: php artisan db:seed');
            return;
        }

        Admin::updateOrCreate(
            ['name' => env('ADMIN_SEED_NAME', 'admin')],
            ['password' => $password], // hashed automatically by the model
        );
    }
}
