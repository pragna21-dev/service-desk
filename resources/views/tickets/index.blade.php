<h1>All Tickets</h1>

@foreach($tickets as $ticket)
{{ $ticket['id']}}
{{ $ticket['subject'] }}
{{ $ticket['customer'] }}
{{ $ticket['priority'] }}
{{ $ticket['status'] }}
{{ $ticket['created_at'] }}
<br>
@endforeach