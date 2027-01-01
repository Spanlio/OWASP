@extends('layouts.app')
@section('title', 'Administratori')
@section('content')
<h1>Administratori</h1>
<div class="table-wrap card">
    <table>
        <tr><th>Lietotājvārds</th><th>E-pasts</th></tr>
        @foreach ($administrators as $administrator)
            <tr>
                <td>{{ $administrator->username }}</td>
                <td>{{ $administrator->email }}</td>
            </tr>
        @endforeach
    </table>
</div>

<h2>Piešķirt administratora tiesības</h2>
<form class="card" method="post" action="{{ route('admin.administrators.store') }}">
    @csrf
    <p>Administrators redz visus pieteikumus, maina to statusu un var iecelt citus administratorus.</p>
    <x-field name="email" label="Lietotāja e-pasts" type="email" maxlength="255" autocomplete="off" />
    <x-field name="current_password" label="Tava parole" type="password" autocomplete="current-password" />
    <button>Padarīt par administratoru</button>
</form>
<p class="muted">Tiesības var noņemt tikai no servera komandrindas.</p>
@endsection
