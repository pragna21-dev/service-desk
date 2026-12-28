@extends('layouts.app')
@section('title', 'Tickets')
@section('content')

<p>Welcome to the ticket management system.</p>
<h2>All Tickets</h2>

@forelse($tickets as $ticket)
<p>
    <strong>Ticket ID:</strong> {{ $ticket['id'] }}
</p>

<p>
    <strong>Subject:</strong>
    <a href="{{ route('tickets.show', $ticket['id']) }}">
        {{ $ticket['subject'] }}
    </a>
</p>

<p>Customer: {{ $ticket['customer'] }}</p>
<p>Priority: {{ $ticket['priority'] }}</p>
<p>Status: {{ $ticket['status'] }}</p>
<p>Created: {{ $ticket['created_at'] }}</p>

<hr>

@empty

<p>No tickets found</p>

@endforelse



@endsection