<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Comment;

class Ticket extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'assigned_to',
        'title',
        'description',
        'status',
        'priority',
    ];
    // Ticket belongs to one customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    // Ticket belongs to one agent
    public function agent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    // Ticket has many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    // Open tickets scope
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    } //Ticket::open()->get();  Ticket::open()->pluck('title');   Ticket::open()->count();

    // High priority tickets
    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'high');
    }
    //Ticket::highPriority()->get();       Ticket::highPriority()->get()->count();
}
