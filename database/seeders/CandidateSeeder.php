<?php

namespace Database\Seeders;

use App\Models\CandidateProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    $candidate = Role::where('name','candidate')->get();
    $users = User::whereAttachedTo($candidate)->get();

    foreach ($users as $user) {
        CandidateProfile::factory()->create([
            'user_id' => $user->id,
        ]);
    }
}
}
