<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // [
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]
        $candidate = Role::where('name','candidate')->get();
        User::factory()->count(20)->hasAttached($candidate)->create();
        $recuiter = Role::where('name','recruiter')->get();
        User::factory()->count(5)->hasAttached($recuiter)->create();
        $admin = Role::where('name','admin')->get();
        User::factory()->hasAttached($admin)->create();
    }
}
