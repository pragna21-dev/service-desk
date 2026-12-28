@extends('layouts.app')
@section('title', 'Create Ticket')
@section('content')

<h2>Create New Ticket</h2>

<form action="{{ route('tickets.store')}}" method="POST">
    @csrf
    <!-- Cross-Site Request Forgery protection  attack protect using csrf token....if not token->error 419 Page Expired-->
    <div>
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject">
    </div>

    <div>
        <label for="customer_name">Customer Name</label>
        <input type="text" id="customer_name" name="customer_name">
    </div>

    <div>
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
            <option value="">Select Priority</option>
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>
    </div>

    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>
    </div>

    <button type="submit">Submit Ticket</button>

</form>

@endsection