<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;
use App\Models\User;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $jenis = $this->faker->randomElement([
            'INSTAGRAM',
            'EMAIL',
            'WHATSAPP'
        ]);

        return [
            'user_id' => User::factory(),

            'jenis_kontak' => $jenis,

            'kontak' => match ($jenis) {
                'INSTAGRAM' => '@' . $this->faker->userName(),
                'EMAIL' => $this->faker->safeEmail(),
                'WHATSAPP' => $this->faker->phoneNumber(),
            },
        ];
    }
}