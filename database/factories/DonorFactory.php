<?php

namespace Database\Factories;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donor>
 */
class DonorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'blood_type' => fake()->randomElement(BloodRequest::BLOOD_TYPES),
            'rhesus' => fake()->randomElement(BloodRequest::RHESUS_TYPES),
            'contact_phone' => '0813'.fake()->numerify('########'),
            'city' => fake()->randomElement([
                'Surabaya',
                'Jakarta Pusat',
                'Bandung',
                'Malang',
                'Semarang',
                'Yogyakarta',
                'Medan',
                'Makassar',
            ]),
            'availability' => fake()->randomElement([
                Donor::AVAILABILITY_AVAILABLE,
                Donor::AVAILABILITY_AVAILABLE,
                Donor::AVAILABILITY_AVAILABLE,
                Donor::AVAILABILITY_UNAVAILABLE,
            ]),
            'notes' => fake()->optional(0.6)->sentence(),
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'availability' => Donor::AVAILABILITY_AVAILABLE,
        ]);
    }

    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => [
            'availability' => Donor::AVAILABILITY_UNAVAILABLE,
        ]);
    }
}
