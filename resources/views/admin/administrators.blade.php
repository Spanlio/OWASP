@extends('layouts.app')
@section('title', 'Administratori')
@section('content')
<h1>Administratori</h1>
<div class="table-wrap card">
    <table>
        <tr><th>Lietotājvārds</th><th>E-pasts</th><th>Darbības</th></tr>
        @foreach ($administrators as $administrator)
            <tr>
                <td>{{ $administrator->username }}</td>
                <td>{{ $administrator->email }}</td>
                <td>
                    @if ($administrator->is(auth()->user()))
                        <span class="badge">Tas esi tu</span>
                    @else
                        @php($bag = $errors->getBag("remove{$administrator->id}"))
                        {{-- <details> asks for the password before removing, without JavaScript. --}}
                        <details @if ($bag->any()) open @endif>
                            <summary class="danger-link">Noņemt tiesības</summary>
                            <form class="inline" method="post" action="{{ route('admin.administrators.destroy', $administrator) }}">
                                @csrf @method('delete')
                                <input type="password" name="current_password" placeholder="Tava parole" aria-label="Tava parole" autocomplete="current-password" required>
                                <button class="danger">Noņemt</button>
                            </form>
                            @if ($bag->any())
                                <p class="error">{{ $bag->first('current_password') }}</p>
                            @endif
                        </details>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</div>

<h2>Piešķirt administratora tiesības</h2>
<form class="card" method="post" action="{{ route('admin.administrators.store') }}">
    @csrf
    <p>Administrators redz visus pieteikumus, maina to statusu un var piešķirt vai noņemt administratora tiesības.</p>
    <x-field name="email" label="Lietotāja e-pasts" type="email" maxlength="255" autocomplete="off" />
    <x-field name="current_password" label="Tava parole" type="password" autocomplete="current-password" />
    <button>Padarīt par administratoru</button>
</form>
@endsection
