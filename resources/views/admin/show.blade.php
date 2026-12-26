@extends('layouts.app')
@section('title', 'Pieteikums Nr. '.$ticket->id)
@section('content')
<h1>Pieteikums Nr. {{ $ticket->id }}</h1>
@include('tickets.details')

<form class="inline" method="post" action="{{ route('admin.tickets.update', $ticket) }}">
    @csrf @method('put')
    <label for="status">Statuss</label>
    <select id="status" name="status">
        @foreach (App\Enums\Status::cases() as $status)
            <option value="{{ $status->value }}" @selected($ticket->status === $status)>{{ $status->label() }}</option>
        @endforeach
    </select>
    <button>Mainīt</button>
</form>
@endsection
