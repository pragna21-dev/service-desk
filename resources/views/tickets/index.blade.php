@extends('layouts.app')
@section('title', 'Tickets')
@section('content')

<p>Welcome to the ticket management system.</p>
<h2>All Tickets</h2>

{{-- Filter links --}}
<div class="ticket-filters">

    <a href="{{ route('tickets.index') }}"
        class="{{ $status === null ? 'active' : '' }}">
        All
    </a>

    <a href="{{ route('tickets.index', ['status' => 'open']) }}"
        class="{{ $status === 'open' ? 'active' : '' }}">
        Open
    </a>

    <a href="{{ route('tickets.index', ['status' => 'in_progress']) }}"
        class="{{ $status === 'in_progress' ? 'active' : '' }}">
        In progress
    </a>

    <a href="{{ route('tickets.index', ['status' => 'closed']) }}"
        class="{{ $status === 'closed' ? 'active' : '' }}">
        Closed
    </a>

</div>
<br>
<hr>
<br>

{{-- Ticket list --}}
@forelse($tickets as $ticket)
<x-ticket-row :ticket="$ticket" />
<hr>
@empty
<p>No tickets found</p>
@endforelse


@endsection