<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header>
    <nav>
        <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
        @php($link = fn (string $pattern) => request()->routeIs($pattern) ? 'page' : 'false')
        <a href="{{ route('home') }}" aria-current="{{ $link('home') }}">Sākumlapa</a>
        <a href="{{ route('security') }}" aria-current="{{ $link('security') }}">Drošības pārskats</a>
        @auth
            <a href="{{ route('tickets.index') }}" aria-current="{{ request()->routeIs('tickets.*') && ! request()->routeIs('tickets.create') ? 'page' : 'false' }}">Mani pieteikumi</a>
            <a href="{{ route('tickets.create') }}" aria-current="{{ $link('tickets.create') }}">Jauns pieteikums</a>
            @can('admin')
                <a href="{{ route('admin.tickets.index') }}" aria-current="{{ $link('admin.tickets.*') }}">Visi pieteikumi</a>
                <a href="{{ route('admin.administrators.index') }}" aria-current="{{ $link('admin.administrators.*') }}">Administratori</a>
            @endcan
            <a href="{{ route('profile.edit') }}" aria-current="{{ $link('profile.*') }}">Profils</a>
        @endauth
        @guest
            <a href="{{ route('login') }}" aria-current="{{ $link('login') }}">Pieteikties</a>
            <a href="{{ route('register') }}" aria-current="{{ $link('register') }}">Reģistrēties</a>
        @endguest
        @auth
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <span class="muted">{{ auth()->user()->username }}</span>
                <button class="secondary">Iziet</button>
            </form>
        @endauth
    </nav>
</header>
<main>
    @if (session('status'))
        <p class="flash" role="status">{{ session('status') }}</p>
    @endif
    @if (count($errors->getBags()))
        <p class="flash failed" role="alert">Neizdevās. Pārbaudi atzīmētos laukus.</p>
    @endif
    @yield('content')
</main>
</body>
</html>
