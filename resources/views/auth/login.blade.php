@extends('layouts.app')
@section('title', 'Pieteikties')
@section('content')
<h1>Pieteikties</h1>
<form class="card" method="post" action="{{ route('login') }}">
    @csrf
    <x-field name="email" label="E-pasts" type="email" autocomplete="email" maxlength="255" />
    <x-field name="password" label="Parole" type="password" autocomplete="current-password" />
    <button>Pieteikties</button>
</form>
<p>Nav konta? <a href="{{ route('register') }}">Reģistrēties</a></p>
@endsection
