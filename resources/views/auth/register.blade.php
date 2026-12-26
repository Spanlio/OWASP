@extends('layouts.app')
@section('title', 'Reģistrēties')
@section('content')
<h1>Reģistrēties</h1>
<form class="card" method="post" action="{{ route('register') }}">
    @csrf
    <x-field name="username" label="Lietotājvārds" autocomplete="username" maxlength="30" />
    <x-field name="email" label="E-pasts" type="email" autocomplete="email" maxlength="255" />
    <x-field name="password" label="Parole" type="password" autocomplete="new-password" />
    <p class="muted">Vismaz 12 simboli, lielie un mazie burti un cipari.</p>
    <x-field name="password_confirmation" label="Parole atkārtoti" type="password" autocomplete="new-password" />
    <button>Izveidot kontu</button>
</form>
<p>Jau ir konts? <a href="{{ route('login') }}">Pieteikties</a></p>
@endsection
