@extends('layouts.app')
@section('title', 'Drošības pārskats')
@section('content')
<h1>Drošības pārskats</h1>
<p>Kā šajā projektā novērsts katrs <strong>OWASP Top 10:2025</strong> risks: risinājums, vieta kodā un pārbaude.</p>

<section class="card">
    <h2>A01: Broken Access Control</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Profils un pieteikumi prasa pieteikšanos (<code>auth</code> middleware).</li>
        <li>Saraksts tiek veidots no pieteiktā lietotāja relācijas, tāpēc svešus ierakstus neielādē.</li>
        <li>Katru atvēršanu, labošanu un dzēšanu pārbauda politika. Svešam ierakstam atbild ar 404, neatklājot, ka tas eksistē.</li>
        <li>Administratora lapas sargā <code>can:admin</code>.</li>
        <li>CSRF: Laravel pārbauda pieprasījuma izcelsmi (<code>Sec-Fetch-Site</code>) vai <code>_token</code>.</li>
        <li>SSRF: lietotne neveic pieprasījumus uz lietotāja norādītām adresēm.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>app/Policies/TicketPolicy.php</code> – <code>view()</code>, <code>update()</code>, <code>delete()</code>, <code>owner()</code></li>
        <li><code>app/Http/Controllers/TicketController.php</code> – <code>index()</code> un <code>Gate::authorize()</code> pārējās metodēs</li>
        <li><code>routes/web.php</code> – middleware grupas; <code>AppServiceProvider::boot()</code> – <code>Gate::define('admin')</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li>Ar lietotāju B atver lietotāja A pieteikumu, piemēram, <code>/tickets/1</code> → <strong>404</strong>.</li>
        <li>Ar parastu lietotāju atver <code>/admin/tickets</code> → <strong>403</strong>.</li>
        <li>Terminālī <code>curl -i -X POST {{ url('/logout') }}</code> (bez žetona) → <strong>419</strong>.</li>
    </ul>
</section>

<section class="card">
    <h2>A02: Security Misconfiguration</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Drošības galvenes (CSP, <code>X-Frame-Options</code>, <code>nosniff</code>, HSTS u.c.) visām atbildēm; <code>X-Powered-By</code> noņemta.</li>
        <li><code>APP_DEBUG=false</code> pēc noklusējuma; <code>.env</code> nav repozitorijā; tīmeklim pieejama tikai mape <code>public/</code>.</li>
        <li>Produkcijā: tikai HTTPS, sīkdatnes <code>Secure</code>, bloķētas <code>migrate:fresh</code> tipa komandas, pārbaudīta <code>Host</code> galvene.</li>
        <li>Lieki maršruti (piemēram, <code>/up</code>) izņemti.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>app/Http/Middleware/SecurityHeaders.php</code> – <code>handle()</code></li>
        <li><code>bootstrap/app.php</code> – <code>withMiddleware()</code></li>
        <li><code>app/Providers/AppServiceProvider.php</code> – <code>boot()</code>; <code>config/session.php</code> – <code>secure</code>; <code>.env.example</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li><code>curl -I {{ url('/') }}</code> → redzamas drošības galvenes, nav PHP versijas.</li>
        <li>Atver <code>/.env</code> → <strong>404</strong>.</li>
    </ul>
</section>

<section class="card">
    <h2>A03: Software Supply Chain Failures</h2>
    <h3>Risinājums</h3>
    <ul>
        <li><code>composer.lock</code> fiksē precīzas pakotņu versijas.</li>
        <li>Maz atkarību; nav npm un ārēju CDN skriptu; neizmantotās pakotnes izņemtas.</li>
        <li><code>composer audit</code> pārbauda zināmās ievainojamības; GitHub Dependabot piedāvā atjauninājumus.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>composer.json</code> – skripts <code>security</code>; <code>composer.lock</code></li>
        <li><code>.github/dependabot.yml</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li><code>composer run security</code> → „No security vulnerability advisories found”.</li>
    </ul>
</section>

<section class="card">
    <h2>A04: Cryptographic Failures</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Paroles jauc ar <strong>Argon2id</strong>.</li>
        <li>Pieteikuma e-pasts, tālrunis un ziņojums datubāzē šifrēti (AES-256 ar integritātes kodu).</li>
        <li>Sesijas dati šifrēti; produkcijā tikai HTTPS un HSTS.</li>
        <li>Atslēga <code>APP_KEY</code> ir tikai <code>.env</code> failā.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>config/hashing.php</code>; <code>app/Models/User.php</code> – <code>casts()</code></li>
        <li><code>app/Models/Ticket.php</code> – <code>casts()</code></li>
        <li><code>.env.example</code> – <code>SESSION_ENCRYPT=true</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li><code>sqlite3 database/database.sqlite "select password from users"</code> → sākas ar <code>$argon2id$</code>.</li>
        <li><code>sqlite3 database/database.sqlite "select phone, message from tickets"</code> → nesalasāms šifrēts teksts.</li>
    </ul>
</section>

<section class="card">
    <h2>A05: Injection</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>SQL: visi vaicājumi caur Eloquent ar saistītiem parametriem.</li>
        <li>XSS: Blade <code>@{{ }}</code> ekranē izvadi; CSP aizliedz jebkādus skriptus.</li>
        <li>Visa ievade tiek pārbaudīta serverī (tips, garums, formāts, atļautās vērtības).</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>TicketController</code> – <code>index()</code>, <code>validated()</code></li>
        <li><code>resources/views/tickets/details.blade.php</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li>Meklēšanā ievadi <code>' OR 1=1 --</code> → „Nekas netika atrasts”.</li>
        <li>Tematā ievadi <code>&lt;script&gt;alert(1)&lt;/script&gt;</code> → parādās kā parasts teksts.</li>
    </ul>
</section>

<section class="card">
    <h2>A06: Insecure Design</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Administratora lomu var piešķirt tikai no servera komandrindas.</li>
        <li>Īpašnieku un statusu nevar iesūtīt formā.</li>
        <li>Mazākās privilēģijas: administrators maina tikai statusu, nevis saturu.</li>
        <li>Ierobežots reģistrāciju, pieteikšanās mēģinājumu un jaunu pieteikumu skaits minūtē.</li>
        <li>Konta dzēšanai atkārtoti jāievada parole.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>app/Console/Commands/MakeAdmin.php</code> – <code>handle()</code></li>
        <li><code>app/Models/Ticket.php</code> – <code>#[Fillable]</code></li>
        <li><code>AppServiceProvider::boot()</code> – <code>RateLimiter::for()</code>; <code>ProfileController::destroy()</code></li>
        <li><code>app/Http/Controllers/Admin/TicketController.php</code> – <code>update()</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li>Iesniedz 6 pieteikumus vienas minūtes laikā → sestajā <strong>429</strong>.</li>
        <li>Profilā dzēs kontu ar nepareizu paroli → konts netiek dzēsts.</li>
    </ul>
</section>

<section class="card">
    <h2>A07: Authentication Failures</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Parole: vismaz 12 simboli, lielie un mazie burti, cipari, nav atrodama datu noplūdēs (Have I Been Pwned; tiek nosūtīti tikai 5 jaucējvērtības simboli). Ja serviss nav sasniedzams, spēkā paliek pārējie noteikumi.</li>
        <li>Pēc 5 neveiksmīgiem mēģinājumiem bloķēšana uz minūti.</li>
        <li>Vienāds kļūdas paziņojums nepareizam e-pastam un parolei.</li>
        <li>Pēc pieteikšanās jauns sesijas ID; sesija beidzas pēc 30 minūtēm bez darbības.</li>
        <li>Pēc paroles maiņas pārējās ierīces tiek atslēgtas.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>LoginController</code> – <code>store()</code>, <code>destroy()</code>; <code>RegisterController::store()</code></li>
        <li><code>AppServiceProvider::boot()</code> – <code>Password::defaults()</code></li>
        <li><code>routes/web.php</code> – <code>auth.session</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li>6 reizes ievadi nepareizu paroli → paziņojums par bloķēšanu.</li>
        <li>Reģistrējies ar paroli <code>Password1234</code> → noraidīta kā noplūdusi.</li>
        <li>Pieteicies divos pārlūkos, vienā nomaini paroli → otrā nākamajā klikšķī esi atslēgts.</li>
    </ul>
</section>

<section class="card">
    <h2>A08: Software or Data Integrity Failures</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Sīkdatnes ir šifrētas un parakstītas; mainītu sīkdatni serveris noraida.</li>
        <li>Sesijas dati JSON formātā (nav PHP objektu deserializācijas).</li>
        <li>Šifrētajiem laukiem ir integritātes kods: datubāzē mainīta vērtība netiek pieņemta.</li>
        <li>Masveida piešķiršana tikai atļautajiem laukiem; pakotnes pārbauda pēc <code>composer.lock</code>; nav ārēju skriptu.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>config/session.php</code> – <code>serialization</code></li>
        <li><code>app/Models/User.php</code>, <code>app/Models/Ticket.php</code> – <code>#[Fillable]</code>, <code>casts()</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li>Pārlūka izstrādātāja rīkos nomaini sesijas sīkdatnes vērtību → esi atslēgts.</li>
        <li>Testa pieteikumam: <code>sqlite3 database/database.sqlite "update tickets set message='x' where id=1"</code> → atverot redzama 500 kļūdas lapa, nevis viltoti dati.</li>
    </ul>
</section>

<section class="card">
    <h2>A09: Security Logging and Alerting Failures</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Atsevišķā žurnālā: reģistrācija, pieteikšanās (arī neveiksmīga), bloķēšana, atteikta piekļuve, paroles maiņa, konta dzēšana, lomu un statusu maiņa.</li>
        <li>Paroles un žetonus nepieraksta. Žurnālu glabā 90 dienas.</li>
        <li>Brīdinājums: bloķēšanu pieraksta ar līmeni <code>alert</code>, un, ja norādīts <code>LOG_SLACK_WEBHOOK_URL</code>, nosūta uz Slack.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>app/Listeners/LogSecurityEvents.php</code> – <code>subscribe()</code></li>
        <li><code>bootstrap/app.php</code> – <code>withExceptions()</code></li>
        <li><code>config/logging.php</code> – kanāli <code>security</code>, <code>security_alerts</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li>Terminālī <code>tail -f storage/logs/security-*.log</code>, tad ievadi nepareizu paroli → parādās „Login failed”.</li>
        <li>Atver svešu pieteikumu → parādās „Request refused”.</li>
    </ul>
</section>

<section class="card">
    <h2>A10: Mishandling of Exceptional Conditions</h2>
    <h3>Risinājums</h3>
    <ul>
        <li>Savas kļūdu lapas bez tehniskām detaļām; sīkāka informācija tikai servera žurnālā <code>storage/logs/laravel-*.log</code>.</li>
        <li>Kļūdas gadījumā piekļuve tiek liegta: politika pēc noklusējuma atsaka, neatšifrējamus datus nerāda.</li>
        <li>Konta un tā pieteikumu dzēšana ir viena datubāzes operācija (kaskāde): vai nu viss, vai nekas.</li>
    </ul>
    <h3>Kodā</h3>
    <ul>
        <li><code>resources/views/errors/</code></li>
        <li><code>.env.example</code> – <code>APP_DEBUG=false</code></li>
        <li><code>database/migrations/…_create_tickets_table.php</code> – <code>cascadeOnDelete()</code></li>
    </ul>
    <h3>Pārbaude</h3>
    <ul>
        <li>Atver <code>/nav-tadas-lapas</code> → sava 404 lapa.</li>
        <li>A08 datubāzes pārbaude → 500 lapa bez koda un ceļiem; detaļas žurnālā.</li>
    </ul>
</section>
@endsection
