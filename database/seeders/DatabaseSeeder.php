<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            // Add other seeders here
        ]);
         // User::factory(10)->create();

          // Create admin user
         User::create([
             'is_delete' => 0,
             'username' => 'admin',
             'first_name' => 'Admin',
             'last_name' => 'User',
             'phone' => '1234567890',
             'email' => 'admin@example.com',
             'email_verified_at' => Carbon::now(),
             'password' => Hash::make('123'),
             'last_time_password_update' => Carbon::now(),
             'failed_login' => 0,
             'is_locked' => 0,
             'locked_at' => null,
             'last_login_at' => null,
             'password_decrypt' => '123', // Note: Storing plaintext passwords is not recommended
         ]);

         // Create test user
         User::create([
             'is_delete' => 0,
             'username' => 'testuser',
             'first_name' => 'Test',
             'last_name' => 'User',
             'phone' => '0987654321',
             'email' => 'test@example.com',
             'email_verified_at' => Carbon::now(),
             'password' => Hash::make('Test@123'),
             'last_time_password_update' => Carbon::now(),
             'failed_login' => 0,
             'is_locked' => 0,
             'locked_at' => null,
             'last_login_at' => null,
             'password_decrypt' => 'Test@123', // Note: Storing plaintext passwords is not recommended
         ]);
    }
}