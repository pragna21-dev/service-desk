@extends('layouts.app')

@section('title', 'Ticket Details')

@section('content')


<h2>Ticket Details
    <!-- <a href="{{ route('tickets.index') }}" style="padding-left: 20px;"><-- Back to tickets</a> -->
</h2>

<div class="ticket-details">

    <p><strong>Ticket ID:</strong> {{ $ticket['id'] }}</p>

    <p><strong>Subject:</strong> {{ $ticket['subject'] }}</p>

    <p><strong>Customer:</strong> {{ $ticket['customer'] }}</p>

    <p><strong>Priority:</strong> {{ $ticket['priority'] }}</p>

    <p><strong>Status:</strong> {{ $ticket['status'] }}</p>

    <p><strong>Created Date:</strong> {{ $ticket['created_at'] }}</p>

</div>



@endsection