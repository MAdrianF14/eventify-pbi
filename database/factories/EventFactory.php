<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $types = ['seminar', 'workshop', 'pelatihan'];
        $modes = ['online', 'offline'];
        $type = $this->faker->randomElement($types);
        $mode = $this->faker->randomElement($modes);
        
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraphs(3, true),
            'image' => null, // Bisa diisi manual atau generate
            'type' => $type,
            'event_mode' => $mode,
            'event_date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'location' => $mode === 'offline' ? $this->faker->address : null,
            'registration_link' => $this->faker->optional()->url,
            'organizer' => $this->faker->company,
            'views' => $this->faker->numberBetween(0, 1000),
        ];
    }
}