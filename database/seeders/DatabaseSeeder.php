<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PortfolioSeeder::class);

        if (app()->environment(['local', 'testing'])) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@demo.com'],
                [
                    'name' => 'Administrator Portofolio',
                    'password' => Hash::make('password123'),
                ],
            );

            $admin->forceFill(['is_admin' => true])->save();
        }
    }
}
