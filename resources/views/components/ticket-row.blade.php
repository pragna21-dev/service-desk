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
        {{ $ticket['priority'] === 'high' ? 'badge-danger' : 
           ($ticket['priority'] === 'medium' ? 'badge-warning' : 'badge-success') }}">
                {{ $ticket['priority'] }}
            </span>

            {{-- Status badge --}}
            <span class="badge
        {{ $ticket['status'] === 'open' ? 'badge-success' : 
           ($ticket['status'] === 'in_progress' ? 'badge-warning' : 'badge-secondary') }}">
                {{ $ticket['status'] }}
            </span>
        </div>
    </div>
</div>