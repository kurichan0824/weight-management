<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\weightLog;

class WeightLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => 1,
            'date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'weight' => $this->faker->randomFloat(1,45.0, 70.0),
            'calories' => $this->faker->numberBetween(1200,2500),
            'exercise_time' => sprintf('%02d:%02d:00',
                $this->faker->numberBetween(0, 2),
                $this->faker->numberBetween(0, 59)
            ),
            'exercise_content' => $this->faker->randomElement([
                'ウォーキング30分',
                'ジョギング45分',
                '筋トレ1時間',
                'ヨガ30分',
                '水泳1時間',
                'サイクリング40分',
                null,
            ]),
        ];
    }
}
