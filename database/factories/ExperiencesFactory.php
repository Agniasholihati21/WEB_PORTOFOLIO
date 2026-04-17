<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Experiences;
use App\Models\User;

class ExperiencesFactory extends Factory
{
    protected $model = Experiences::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-3 years', '-1 year');
        $endDate = $this->faker->dateTimeBetween($startDate, 'now');

        $isOngoing = $this->faker->boolean(30); // 30% masih berlangsung

        return [
            'user_id' => User::factory(),

            'posisi' => $this->faker->randomElement([
                'Web Developer',
                'Frontend Developer',
                'Backend Developer',
                'Fullstack Developer',
                'Intern Developer'
            ]),

            'nama_organisasi' => $this->faker->company(),

            'tanggal_mulai' => $startDate,

            'tanggal_akhir' => $isOngoing ? null : $endDate,

            'status' => $isOngoing ? 'ONGOING' : 'SELESAI',

            'deskripsi' => $this->faker->sentence(10),
        ];
    }
}