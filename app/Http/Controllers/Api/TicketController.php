<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Ticket;
use App\Http\Resources\TicketResource;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.  GET /api/tickets
     */
    public function index(Request $request)
    {
        // $tickets = Ticket::all();
        $tickets = Ticket::with('customer')
            ->withCount('comments')
            ->when(
                $request->status,
                fn($q, $status) =>
                $q->where('status', $status)
            )
            ->when(
                $request->priority,
                fn($q, $p) =>
                $q->where('priority', $p)
            )
            ->when($request->search, function ($q, $search) {
                $q->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return TicketResource::collection($tickets);
        // return response()->json(['success' => true, 'data' => $tickets], 200);
    }

    /**
     * Store a newly created resource in storage.   Create a ticket
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'assigned_to' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:open,in_progress,closed',
            'priority' => 'required|in:low,medium,high',
        ]);


        $ticket = Ticket::create($validated);

        // return response()->json([
        //     'success' => true,
        //     'message' => 'Ticket created successfully',
        //     'data' => $ticket
        // ], 201);
        return (new TicketResource($ticket))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.     // 3. GET /api/tickets/{ticket}  Get one ticket
     */
    public function show(Ticket $ticket)
    {
        // return response()->json(['success' => true, 'data' => $ticket], 200);
        return new TicketResource($ticket);

        // $ticket = Ticket::findOrFail($id);
        // return response()->json([
        //     'success' => true,
        //     'data' => $ticket
        // ], 200);
    }

    /**
     * Update the specified resource in storage.  Update a ticket
     */
    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'user_id' => 'sometimes|required|exists:users,id',
            'assigned_to' => 'sometimes|nullable|exists:users,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'status' => 'sometimes|required|in:open,in_progress,closed',
            'priority' => 'sometimes|required|in:low,medium,high',
        ]);

        $ticket->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ticket updated successfully',
            'data' => $ticket
        ], 200);
    }

    /**
     * Remove the specified resource from storage. Delete a ticket
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ticket deleted successfully'
        ]);
    }
}
