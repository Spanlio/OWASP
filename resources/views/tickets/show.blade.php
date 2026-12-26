@extends('layouts.app')
@section('title', 'Pieteikums Nr. '.$ticket->id)
@section('content')
<h1>Pieteikums Nr. {{ $ticket->id }}</h1>
@include('tickets.details')

@can('update', $ticket)
    <a class="button" href="{{ route('tickets.edit', $ticket) }}">Labot</a>
    {{-- <details> gives a confirmation step without JavaScript. --}}
    <details>
        <summary>Dzēst pieteikumu</summary>
        <form method="post" action="{{ route('tickets.destroy', $ticket) }}">
            @csrf @method('delete')
            <button class="danger">Jā, dzēst</button>
        </form>
    </details>
@endcan
@endsection
