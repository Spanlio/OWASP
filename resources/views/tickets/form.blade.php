@extends('layouts.app')
@section('title', $ticket->exists ? 'Labot pieteikumu' : 'Jauns pieteikums')
@section('content')
<h1>{{ $ticket->exists ? 'Labot pieteikumu' : 'Jauns pieteikums' }}</h1>
<form class="card" method="post" action="{{ $ticket->exists ? route('tickets.update', $ticket) : route('tickets.store') }}">
    @csrf
    @if ($ticket->exists) @method('put') @endif

    <x-field name="email" label="E-pasts" type="email" :value="$ticket->email" maxlength="255" />
    <x-field name="phone" label="Tālrunis" type="tel" :value="$ticket->phone" maxlength="20" placeholder="+371 20000000" />
    <x-field name="subject" label="Temats" :value="$ticket->subject" maxlength="150" />

    <label for="priority">Prioritāte</label>
    <select id="priority" name="priority">
        @foreach (App\Enums\Priority::cases() as $priority)
            <option value="{{ $priority->value }}" @selected(old('priority', $ticket->priority?->value) === $priority->value)>{{ $priority->label() }}</option>
        @endforeach
    </select>
    @error('priority') <p class="error">{{ $message }}</p> @enderror

    <label for="message">Ziņojums</label>
    <textarea id="message" name="message" maxlength="5000" required>{{ old('message', $ticket->message) }}</textarea>
    @error('message') <p class="error">{{ $message }}</p> @enderror

    <button>{{ $ticket->exists ? 'Saglabāt' : 'Iesniegt' }}</button>
</form>
@endsection
