<?php

namespace Database\Seeders;

use App\Models\Lagna;
use App\Models\User;
use Hash;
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
        // User::factory(10)->create();
        Lagna::create([
            "name"=> "test",
        ]);
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password'=>Hash::make('12345678'),
            'n_id'=>'test',
            'phone'=>'011',
            'role'=>'user',
            'voted'=>0,
            'lagna_id'=>1
        ]);
    }
}
