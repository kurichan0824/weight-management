<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class WeightDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);
      WeightTarget::factory()->create([
            'user_id' => $user->id,
            'target_weight' => 45.0,
        ]);
        WeightLog::factory()->count(35)->create([
            'user_id' => $user->id,
        ]);
    }


    }