@extends('layouts.app')
@section('title', 'Visi pieteikumi')
@section('content')
<h1>Visi pieteikumi</h1>
<div class="table-wrap card">
    <table>
        <tr><th>Nr.</th><th>Lietotājs</th><th>Temats</th><th>Prioritāte</th><th>Statuss</th></tr>
        @forelse ($tickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->user->username }}</td>
                <td><a href="{{ route('admin.tickets.show', $ticket) }}">{{ $ticket->subject }}</a></td>
                <td>{{ $ticket->priority->label() }}</td>
                <td>{{ $ticket->status->label() }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Pieteikumu nav.</td></tr>
        @endforelse
    </table>
</div>
{{ $tickets->links('pagination') }}
@endsection
