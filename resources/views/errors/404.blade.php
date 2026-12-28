@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')

<h1>404 - Page Not Found</h1>

<p>Sorry, the page or ticket you are looking for does not exist.</p>

<a href="{{ route('tickets.index') }}">
    Back to Tickets
</a>

@endsection