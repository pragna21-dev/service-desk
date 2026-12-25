<?php
// 2.Add a hardcoded list of at least 8 tickets in one private method 
// of the controller (for example private function tickets()),
//  each with id, subject, customer, priority (low, medium, high), 
//  status (open, in_progress, closed) and created_at. Return them as a collection with collect()

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{
    private function tickets()
    {
        $tickitsList = [
            [
                'id' => 1,
                'subject' => 'Login Issue',
                'customer' => 'Rahul',
                'priority' => 'high',
                'status' => 'open',
                'created_at' => '2026-12-25'
            ],
            [
                'id' => 2,
                'subject' => 'Payment Failed',
                'customer' => 'Priya',
                'priority' => 'medium',
                'status' => 'in_progress',
                'created_at' => '2026-12-24'
            ],
            [
                'id' => 3,
                'subject' => 'Registration Issue',
                'customer' => 'Amit',
                'priority' => 'low',
                'status' => 'closed',
                'created_at' => '2026-12-23'
            ],
            [
                'id' => 4,
                'subject' => 'Password Reset',
                'customer' => 'Neha',
                'priority' => 'high',
                'status' => 'open',
                'created_at' => '2026-12-22'
            ],
            [
                'id' => 5,
                'subject' => 'Account Locked',
                'customer' => 'Vijay',
                'priority' => 'medium',
                'status' => 'in_progress',
                'created_at' => '2026-12-21'
            ],
            [
                'id' => 6,
                'subject' => 'Website Error',
                'customer' => 'Kiran',
                'priority' => 'high',
                'status' => 'open',
                'created_at' => '2026-12-20'
            ],
            [
                'id' => 7,
                'subject' => 'Profile Update',
                'customer' => 'Meera',
                'priority' => 'low',
                'status' => 'closed',
                'created_at' => '2026-12-19'
            ],
            [
                'id' => 8,
                'subject' => 'Email Not Received',
                'customer' => 'Jay',
                'priority' => 'medium',
                'status' => 'in_progress',
                'created_at' => '2026-12-18'
            ]
        ];
        return collect($tickitsList);
    }
    public function index()
    {
        $tickets = $this->tickets();
        return view('tickets.index', compact('tickets'));
    }
    public function create()
    {
        return view('tickets.create');
    }
    public function show($id)
    {
        // Get tickets
        $tickets = $this->tickets();
        // Find ticket using firstWhere()
        $ticket = $tickets->firstWhere('id', $id);
        // Check if ticket exists
        if (!$ticket) {
            abort(404);
        }
        // Return view
        return view('tickets.show', compact('ticket'));
    }
}
