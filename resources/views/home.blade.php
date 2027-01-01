@extends('layouts.app')
@section('title', 'Sākumlapa')
@section('content')
<div class="hero">
    <h1>Pieteikumu sistēma</h1>
    <p>Droša tīmekļa lietotne, kurā var reģistrēties, iesniegt pieteikumus un sekot līdzi to statusam. Katrs lietotājs redz tikai savus pieteikumus.</p>
    @auth
        <a class="button" href="{{ route('tickets.create') }}">Jauns pieteikums</a>
        <a class="button secondary" href="{{ route('tickets.index') }}">Mani pieteikumi</a>
    @else
        <a class="button" href="{{ route('register') }}">Reģistrēties</a>
        <a class="button secondary" href="{{ route('login') }}">Pieteikties</a>
    @endauth
</div>

<h2>Kā lietot</h2>
<ol class="card">
    <li>Sadaļā <strong>Reģistrēties</strong> izveido kontu (parolē vismaz 12 simboli, lielie un mazie burti, cipari).</li>
    <li>Sadaļā <strong>Jauns pieteikums</strong> aizpildi formu: e-pasts, tālrunis, temats, prioritāte un ziņojums.</li>
    <li>Sadaļā <strong>Mani pieteikumi</strong> apskati, meklē, labo vai dzēs savus pieteikumus.</li>
    <li>Sadaļā <strong>Profils</strong> maini lietotājvārdu un paroli vai dzēs kontu.</li>
    <li>Administrators sadaļā <strong>Visi pieteikumi</strong> redz visus pieteikumus un maina to statusu.</li>
    <li>Sadaļā <strong>Administratori</strong> administrators var piešķirt vai noņemt administratora tiesības.</li>
</ol>

<h2>Ietvars: Laravel {{ Illuminate\Foundation\Application::VERSION }}</h2>
<p>Laravel ir PHP tīmekļa ietvars. Tas dod gatavu struktūru un pārbaudītus rīkus, lai maršrutēšana, datubāze, autentifikācija un aizsardzība nebūtu jāraksta no nulles.</p>
<div class="table-wrap card">
    <table>
        <tr><th>Iespēja</th><th>Kas tas ir un ko dod</th><th>Šajā projektā</th></tr>
        <tr><td>MVC</td><td>Model–View–Controller: dati, attēlojums un loģika ir nodalīti, tāpēc kods ir pārskatāms un viegli maināms.</td><td><code>app/Models</code>, <code>resources/views</code>, <code>app/Http/Controllers</code></td></tr>
        <tr><td>Routing</td><td>Maršruti nosaka, kura funkcija apstrādā konkrētu adresi un HTTP metodi.</td><td><code>routes/web.php</code></td></tr>
        <tr><td>Blade</td><td>Veidņu dzinējs: kopīgs izkārtojums, komponentes un automātiska HTML ekranēšana (aizsardzība pret XSS).</td><td><code>resources/views/layouts/app.blade.php</code></td></tr>
        <tr><td>Migrācijas</td><td>Datubāzes struktūra aprakstīta kodā, tāpēc to var versionēt un atkārtoti izveidot uz jebkura datora.</td><td><code>database/migrations</code></td></tr>
        <tr><td>Eloquent ORM</td><td>Darbs ar datubāzi caur PHP objektiem; vaicājumos parametri tiek saistīti, nevis ielīmēti SQL tekstā.</td><td><code>app/Models/Ticket.php</code></td></tr>
        <tr><td>Middleware</td><td>Filtri, caur kuriem iet katrs pieprasījums pirms un pēc kontroliera.</td><td><code>app/Http/Middleware/SecurityHeaders.php</code>, <code>auth</code>, <code>throttle</code></td></tr>
        <tr><td>Auth</td><td>Gatava lietotāju autentifikācija: sesijas, paroļu jaukšana, pieteikšanās pārbaude.</td><td><code>LoginController</code>, <code>RegisterController</code></td></tr>
        <tr><td>Policies un Gates</td><td>Autorizācija: kas ko drīkst darīt.</td><td><code>app/Policies/TicketPolicy.php</code></td></tr>
        <tr><td>Validācija</td><td>Ievades datu pārbaude serverī ar gataviem noteikumiem.</td><td><code>TicketController::validated()</code></td></tr>
    </table>
</div>

<h2>Artisan CLI</h2>
<p>Artisan ir Laravel komandrinda (<code>php artisan …</code>). Tā nepieciešama, lai atkārtotus darbus veiktu ātri un vienādi: ģenerētu failus pēc parauga, mainītu datubāzi, palaistu testus un sagatavotu lietotni serverim. Dažas darbības, piemēram, pirmā administratora izveide, ar nolūku ir pieejamas tikai tam, kam ir piekļuve serverim.</p>
<div class="table-wrap card">
    <table>
        <tr><th>Komanda</th><th>Ko dara</th></tr>
        <tr><td><code>php artisan list</code></td><td>Parāda visas pieejamās komandas.</td></tr>
        <tr><td><code>php artisan serve</code></td><td>Palaiž lokālo izstrādes serveri.</td></tr>
        <tr><td><code>php artisan key:generate</code></td><td>Izveido šifrēšanas atslēgu <code>APP_KEY</code>.</td></tr>
        <tr><td><code>php artisan migrate</code></td><td>Izpilda jaunās migrācijas.</td></tr>
        <tr><td><code>php artisan migrate:fresh</code></td><td>Izdzēš visas tabulas un izveido no jauna (tikai izstrādē).</td></tr>
        <tr><td><code>php artisan make:model Ticket -mf</code></td><td>Izveido modeli kopā ar migrāciju un testa datu ģeneratoru.</td></tr>
        <tr><td><code>php artisan make:controller TicketController</code></td><td>Izveido kontrolieri.</td></tr>
        <tr><td><code>php artisan make:policy TicketPolicy</code></td><td>Izveido autorizācijas politiku.</td></tr>
        <tr><td><code>php artisan route:list</code></td><td>Parāda visus maršrutus un to middleware.</td></tr>
        <tr><td><code>php artisan tinker</code></td><td>Interaktīva PHP konsole ar ielādētu lietotni.</td></tr>
        <tr><td><code>php artisan test</code></td><td>Palaiž automātiskos testus.</td></tr>
        <tr><td><code>php artisan optimize</code></td><td>Kešo konfigurāciju, maršrutus un skatus ātrdarbībai serverī.</td></tr>
        <tr><td><code>php artisan app:make-admin epasts</code></td><td>Šī projekta komanda: piešķir administratora lomu (<code>--revoke</code> noņem).</td></tr>
    </table>
</div>
@endsection
