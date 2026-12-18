<?php

namespace Database\Factories;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BloodRequest>
 */
class BloodRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hospitals = [
            ['name' => 'RSUD Dr. Soetomo', 'address' => 'Jl. Mayjen Prof. Dr. Moestopo No. 6-8, Surabaya'],
            ['name' => 'RSUP Dr. Cipto Mangunkusumo', 'address' => 'Jl. Diponegoro No. 71, Jakarta Pusat'],
            ['name' => 'RS Hasan Sadikin', 'address' => 'Jl. Pasteur No. 38, Bandung'],
            ['name' => 'RSUD Saiful Anwar', 'address' => 'Jl. Jaksa Agung Suprapto No. 2, Malang'],
            ['name' => 'RSUP Dr. Kariadi', 'address' => 'Jl. Dr. Sutomo No. 16, Semarang'],
            ['name' => 'RSUP Dr. Sardjito', 'address' => 'Jl. Kesehatan No. 1, Sleman, Yogyakarta'],
        ];

        $hospital = fake()->randomElement($hospitals);

        return [
            'user_id' => User::factory(),
            'patient_name' => fake()->name(),
            'blood_type' => fake()->randomElement(BloodRequest::BLOOD_TYPES),
            'rhesus' => fake()->randomElement(BloodRequest::RHESUS_TYPES),
            'bags_needed' => fake()->numberBetween(1, 5),
            'hospital_name' => $hospital['name'],
            'hospital_address' => $hospital['address'],
            'deadline' => fake()->dateTimeBetween('now', '+14 days'),
            'urgency' => fake()->randomElement([
                BloodRequest::URGENCY_NORMAL,
                BloodRequest::URGENCY_NORMAL,
                BloodRequest::URGENCY_NORMAL,
                BloodRequest::URGENCY_URGENT,
            ]),
            'contact_name' => fake()->name(),
            'contact_phone' => '0812'.fake()->numerify('########'),
            'notes' => fake()->optional(0.6)->sentence(),
            'status' => BloodRequest::STATUS_NEEDED,
        ];
    }

    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'urgency' => BloodRequest::URGENCY_URGENT,
        ]);
    }

    public function normal(): static
    {
        return $this->state(fn (array $attributes) => [
            'urgency' => BloodRequest::URGENCY_NORMAL,
        ]);
    }

    public function fulfilled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BloodRequest::STATUS_FULFILLED,
        ]);
    }

    public function needed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BloodRequest::STATUS_NEEDED,
        ]);
    }

    /**
     * Permintaan yang masih berstatus needed tetapi deadline sudah lewat.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BloodRequest::STATUS_NEEDED,
            'deadline' => now()->subDays(2),
        ]);
    }
}
