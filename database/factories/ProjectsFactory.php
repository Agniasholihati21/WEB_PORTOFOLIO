<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Projects;
use App\Models\User;

class ProjecstFactory extends Factory
{
    protected $model = Projects::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-2 years', '-6 months');
        $endDate = $this->faker->dateTimeBetween($startDate, 'now');

        return [
            'user_id' => User::factory(),

            'project_title' => $this->faker->randomElement([
                'Sistem Kasir (POS)',
                'Aplikasi Manajemen Toko',
                'Game Petualangan 2D',
                'Game Edukasi Anak',
            ]),

            'project_type' => $this->faker->randomElement([
                'MEMBUAT APLIKASI POS',
                'MEMBUAT GAME'
            ]),

            'tanggal_mulai' => $startDate,
            'tanggal_akhir' => $endDate,

            'deskripsi' => $this->faker->sentence(12),
        ];
    }
}