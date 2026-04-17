<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Abouts;
use App\Models\User;

class AboutsFactory extends Factory
{
    protected $model = Abouts::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // otomatis buat user
            'deskripsi_diri' => $this->faker->paragraph(),
            'visi_profesional' => $this->faker->sentence(),
            'misi_profesional' => $this->faker->sentence(),
            'location' => $this->faker->city(),
            'date_of_birth' => $this->faker->date('Y-m-d', '2005-01-01'),
        ];
    }
}