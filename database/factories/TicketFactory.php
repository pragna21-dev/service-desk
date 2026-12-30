<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Ticket;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'assigned_to' => null,

            'title' => fake()->sentence(4),

            'description' => fake()->paragraph(),

            'status' => fake()->randomElement([
                'open',
                'in_progress',
                'closed'
            ]),

            'priority' => fake()->randomElement([
                'low',
                'medium',
                'high'
            ]),
        ];
    }
}
