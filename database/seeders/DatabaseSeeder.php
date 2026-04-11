<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@rplibrary.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@rplibrary.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);

        \App\Models\Book::create([
            'title' => 'Mastering Laravel 13',
            'author' => 'Mas Aldeen',
            'description' => 'The complete guide to mastering the latest Laravel framework.',
            'published_year' => 2026,
            'stock' => 5
        ]);
    }
}
