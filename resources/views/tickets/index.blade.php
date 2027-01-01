@extends('layouts.app')
@section('title', 'Mani pieteikumi')
@section('content')
<h1>Mani pieteikumi</h1>

<form class="inline" method="get" action="{{ route('tickets.index') }}">
    <input type="search" name="q" value="{{ $search }}" placeholder="Meklēt pēc temata" aria-label="Meklēt pēc temata" maxlength="150">
    <button class="secondary">Meklēt</button>
</form>

@if ($tickets->isEmpty())
    <p>{{ $search ? 'Nekas netika atrasts.' : 'Tev vēl nav pieteikumu.' }} <a href="{{ route('tickets.create') }}">Iesniegt pieteikumu</a></p>
@else
    <div class="table-wrap card">
        <table>
            <tr><th>Nr.</th><th>Temats</th><th>Prioritāte</th><th>Statuss</th><th>Iesniegts</th></tr>
            @foreach ($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->subject }}</a></td>
                    <td><x-badge :value="$ticket->priority" /></td>
                    <td><x-badge :value="$ticket->status" /></td>
                    <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                </tr>
            @endforeach
        </table>
    </div>
    {{ $tickets->links('pagination') }}
@endif
@endsection
