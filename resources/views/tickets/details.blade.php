{{-- Everything is printed with {{ }}, which escapes HTML (XSS protection). --}}
<dl class="card">
    <dt>Temats</dt><dd>{{ $ticket->subject }}</dd>
    <dt>Statuss</dt><dd><x-badge :value="$ticket->status" /></dd>
    <dt>Prioritāte</dt><dd><x-badge :value="$ticket->priority" /></dd>
    <dt>E-pasts</dt><dd>{{ $ticket->email }}</dd>
    <dt>Tālrunis</dt><dd>{{ $ticket->phone }}</dd>
    <dt>Iesniegts</dt><dd>{{ $ticket->created_at->format('d.m.Y H:i') }}</dd>
    <dt>Ziņojums</dt><dd class="message">{{ $ticket->message }}</dd>
</dl>
