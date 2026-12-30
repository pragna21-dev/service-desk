<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Ticket;
use App\Models\Comment;

class ServiceDeskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 users
        $users = User::factory()->count(10)->create();

        // Create 20 tickets
        $tickets = Ticket::factory()->count(20)->create([
            'user_id' => fn() => $users->random()->id,
            'assigned_to' => fn() => $users->random()->id,
        ]);

        // Create 2 comments for each ticket
        foreach ($tickets as $ticket) {

            Comment::factory()->count(2)->create([
                'ticket_id' => $ticket->id,
                'user_id' => fn() => $users->random()->id,
            ]);
        }
    }
}
