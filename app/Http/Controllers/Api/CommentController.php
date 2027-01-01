<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // GET /api/tickets/{ticket}/comments
    public function index(Ticket $ticket)
    {
        $comments = $ticket->comments()
            ->with('user')
            ->latest()
            ->get();

        return CommentResource::collection($comments);
    }

    // POST /api/tickets/{ticket}/comments
    public function store(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'body' => 'required|string',
            'is_internal' => 'sometimes|boolean',
        ]);

        $comment = $ticket->comments()->create([
            'user_id' => 12,
            'body' => $validated['body'],
            'is_internal' => $validated['is_internal'] ?? false,
        ]);

        return new CommentResource($comment->load('user'));
    }
}
