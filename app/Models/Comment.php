<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;
use App\Models\User;

class Comment extends Model
{
    use HasFactory;
    protected $fillable = [
        'ticket_id',
        'user_id',
        'body',
        'is_internal',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
    ];
    // Comment belongs to one ticket
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
    // Comment belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
