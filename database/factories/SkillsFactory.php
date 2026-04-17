<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Skills;
use App\Models\User;

class SkillsFactory extends Factory
{
    protected $model = Skills::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // otomatis buat user baru
            'nama_skill' => $this->faker->randomElement([
                'PHP',
                'Laravel',
                'JavaScript',
                'HTML',
                'CSS',
                'Python',
                'MySQL',
                'React',
                'Vue',
                'Node.js'
            ]),
            'tingkat_kemampuan' => $this->faker->randomElement([
                'BEGINNER',
                'INTERMEDIATE',
                'ADVANCED',
                'EXPERT'
            ]),
            'kategori' => $this->faker->randomElement([
                'Frontend',
                'Backend',
                'Database',
                'DevOps',
                'Mobile Development'
            ]),
        ];
    }
}