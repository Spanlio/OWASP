@extends('layouts.app')
@section('title', 'Profils')
@section('content')
<h1>Profils</h1>
<p class="muted">{{ $user->email }}</p>

<h2>Lietotājvārds</h2>
<form class="card" method="post" action="{{ route('profile.username') }}">
    @csrf @method('put')
    <x-field name="username" label="Lietotājvārds" :value="$user->username" maxlength="30" />
    <button>Saglabāt</button>
</form>

<h2>Paroles maiņa</h2>
<form class="card" method="post" action="{{ route('profile.password') }}">
    @csrf @method('put')
    <x-field name="current_password" label="Pašreizējā parole" type="password" bag="password" autocomplete="current-password" />
    <x-field name="password" label="Jaunā parole" type="password" bag="password" autocomplete="new-password" />
    <x-field name="password_confirmation" label="Jaunā parole atkārtoti" type="password" bag="password" autocomplete="new-password" />
    <button>Nomainīt paroli</button>
</form>

<h2>Konta dzēšana</h2>
<form class="card danger-zone" method="post" action="{{ route('profile.destroy') }}">
    @csrf @method('delete')
    <p>Konts un visi tā pieteikumi tiks neatgriezeniski izdzēsti.</p>
    <x-field name="delete_password" label="Apstiprini ar paroli" type="password" bag="delete" autocomplete="current-password" />
    <button class="danger">Dzēst kontu</button>
</form>
@endsection
