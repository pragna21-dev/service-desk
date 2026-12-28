@props(['ticket'])

<div class="ticket-row">
    <div>
        <a href="{{ route('tickets.show', $ticket['id']) }}">
            {{ $ticket['subject'] }}
        </a>

        <p>Customer: {{ $ticket['customer'] }}</p>
        <p>Created: {{ $ticket['created_at'] }}</p>
    </div>

    <div>
        <div>
            {{-- Priority badge --}}
            <span class="badge
        {{ $ticket['priority'] === 'High' ? 'badge-danger' : 
           ($ticket['priority'] === 'Medium' ? 'badge-warning' : 'badge-success') }}">
                {{ $ticket['priority'] }}
            </span>

            {{-- Status badge --}}
            <span class="badge
        {{ $ticket['status'] === 'Open' ? 'badge-success' : 
           ($ticket['status'] === 'Pending' ? 'badge-warning' : 'badge-secondary') }}">
                {{ $ticket['status'] }}
            </span>
        </div>
    </div>
</div>