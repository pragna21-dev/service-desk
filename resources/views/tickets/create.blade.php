@extends('layouts.app')
@section('title', 'Create Ticket')
@section('content')

<h2>Create New Ticket</h2>

<form>
    <input type="text" placeholder="Ticket subject">
    <button type="submit">Submit</button>
</form>

@endsection