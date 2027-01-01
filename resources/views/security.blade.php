@extends('layouts.app')
@section('title', 'Drošības pārskats')
@section('content')
<h1>Drošības pārskats</h1>
<p>Šeit par katru no desmit <strong>OWASP Top 10:2025</strong> riskiem ir paskaidrots, kā tas šajā projektā ir novērsts, kur to atrast kodā un kā to pārbaudīt.</p>

<nav class="toc" aria-label="OWASP punkti">
    @foreach (range(1, 10) as $number)
        <a href="#a{{ sprintf('%02d', $number) }}">A{{ sprintf('%02d', $number) }}</a>
    @endforeach
</nav>

<section class="card" id="a01">
    <h2>A01: Bojāta piekļuves kontrole <span class="muted">(Broken Access Control)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Profilu un pieteikumus var atvērt tikai tad, ja esi pieteicies (<code>auth</code> middleware).</li>
        <li>Pieteikumu sarakstā ielādē tikai paša lietotāja ierakstus, tāpēc sveši tur vispār nenonāk.</li>
        <li>Pirms pieteikuma atvēršanas, labošanas vai dzēšanas serveris pārbauda, vai tas pieder tev. Ja nepieder, saņem atbildi 404, tātad pat neuzzini, ka šāds pieteikums eksistē.</li>
        <li>Administratora lapas var atvērt tikai administrators (<code>can:admin</code>).</li>
        <li>Pret CSRF: Laravel pārbauda, vai forma nosūtīta no šīs pašas vietnes (<code>Sec-Fetch-Site</code> galvene vai <code>_token</code> lauks).</li>
        <li>Pret SSRF: lietotne nekad neveic pieprasījumus uz lietotāja norādītu adresi.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>app/Policies/TicketPolicy.php</code> – <code>view()</code>, <code>update()</code>, <code>delete()</code>, <code>owner()</code></li>
        <li><code>app/Http/Controllers/TicketController.php</code> – saraksts metodē <code>index()</code>, pārējās metodēs <code>Gate::authorize()</code></li>
        <li><code>routes/web.php</code> – maršrutu grupas ar middleware; <code>AppServiceProvider::boot()</code> – <code>Gate::define('admin')</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Piesakies kā cits lietotājs un atver svešu pieteikumu, piemēram, <code>/tickets/1</code> → <strong>404</strong>.</li>
        <li>Kā parasts lietotājs atver <code>/admin/tickets</code> → <strong>403</strong>.</li>
        <li>Terminālī izpildi <code>curl -i -X POST {{ url('/logout') }}</code> (bez CSRF žetona) → <strong>419</strong>.</li>
    </ul>
</section>

<section class="card" id="a02">
    <h2>A02: Neatbilstoša drošības konfigurācija <span class="muted">(Security Misconfiguration)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Katrai atbildei pievienotas drošības galvenes (CSP, <code>X-Frame-Options</code>, <code>nosniff</code>, HSTS u.c.), un PHP versija netiek atklāta (<code>X-Powered-By</code> ir noņemta).</li>
        <li>Atkļūdošanas režīms pēc noklusējuma ir izslēgts (<code>APP_DEBUG=false</code>), <code>.env</code> fails nav repozitorijā, un no pārlūka var piekļūt tikai mapei <code>public/</code>.</li>
        <li>Produkcijā lietotne strādā tikai ar HTTPS, sīkdatnes ir <code>Secure</code>, tiek pārbaudīta <code>Host</code> galvene un nevar izpildīt komandas, kas dzēš datubāzi (piemēram, <code>migrate:fresh</code>).</li>
        <li>Nevajadzīgie maršruti, piemēram, <code>/up</code>, ir izņemti.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>app/Http/Middleware/SecurityHeaders.php</code> – <code>handle()</code></li>
        <li><code>bootstrap/app.php</code> – <code>withMiddleware()</code></li>
        <li><code>app/Providers/AppServiceProvider.php</code> – <code>boot()</code>; <code>config/session.php</code> – <code>secure</code>; <code>.env.example</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Izpildi <code>curl -I {{ url('/') }}</code> → redzamas drošības galvenes, bet PHP versijas nav.</li>
        <li>Mēģini atvērt <code>/.env</code> → <strong>404</strong>.</li>
    </ul>
</section>

<section class="card" id="a03">
    <h2>A03: Programmatūras piegādes ķēdes kļūmes <span class="muted">(Software Supply Chain Failures)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li><code>composer.lock</code> failā ir fiksētas precīzas visu pakotņu versijas.</li>
        <li>Ārējo atkarību ir maz: nav npm pakotņu un skriptu no CDN, un neizmantotās pakotnes ir noņemtas.</li>
        <li><code>composer audit</code> pārbauda, vai pakotnēm nav zināmu ievainojamību, un GitHub Dependabot reizi nedēļā piedāvā atjauninājumus.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>composer.json</code> – skripts <code>security</code>; <code>composer.lock</code></li>
        <li><code>.github/dependabot.yml</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Izpildi <code>composer run security</code> → „No security vulnerability advisories found”.</li>
    </ul>
</section>

<section class="card" id="a04">
    <h2>A04: Šifrēšanas kļūdas <span class="muted">(Cryptographic Failures)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Paroles netiek glabātas atklātā tekstā – datubāzē ir tikai to <strong>Argon2id</strong> jaucējvērtības (hash).</li>
        <li>Pieteikuma e-pasts, tālrunis un ziņojums datubāzē ir šifrēti ar AES-256, turklāt katrai vērtībai ir kontrolkods, kas ļauj pamanīt izmaiņas.</li>
        <li>Arī sesijas dati ir šifrēti, un produkcijā savienojums notiek tikai ar HTTPS (ar HSTS).</li>
        <li>Šifrēšanas atslēga <code>APP_KEY</code> glabājas tikai <code>.env</code> failā.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>config/hashing.php</code>; <code>app/Models/User.php</code> – <code>casts()</code></li>
        <li><code>app/Models/Ticket.php</code> – <code>casts()</code></li>
        <li><code>.env.example</code> – <code>SESSION_ENCRYPT=true</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li><code>sqlite3 database/database.sqlite "select password from users"</code> → katra vērtība sākas ar <code>$argon2id$</code>.</li>
        <li><code>sqlite3 database/database.sqlite "select phone, message from tickets"</code> → redzams tikai nesalasāms šifrēts teksts.</li>
    </ul>
</section>

<section class="card" id="a05">
    <h2>A05: Injekcijas <span class="muted">(Injection)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>SQL injekcija: visi datubāzes vaicājumi iet caur Eloquent, un lietotāja ievadītais tiek nodots kā parametrs, nevis ielīmēts SQL tekstā.</li>
        <li>XSS: Blade <code>@{{ }}</code> izvada tekstu ekranētu, tāpēc HTML tajā neizpildās. Turklāt CSP vispār aizliedz skriptus.</li>
        <li>Serveris pārbauda katru ievadīto lauku: tipu, garumu, formātu un atļautās vērtības.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>TicketController</code> – <code>index()</code>, <code>validated()</code></li>
        <li><code>resources/views/tickets/details.blade.php</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Meklēšanas laukā ieraksti <code>' OR 1=1 --</code> → „Nekas netika atrasts”.</li>
        <li>Pieteikuma tematā ieraksti <code>&lt;script&gt;alert(1)&lt;/script&gt;</code> → tas parādās kā parasts teksts.</li>
    </ul>
</section>

<section class="card" id="a06">
    <h2>A06: Nedrošs dizains <span class="muted">(Insecure Design)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Pirmo administratoru izveido no servera komandrindas. Vietnē tiesības citam lietotājam var piešķirt vai noņemt tikai administrators, vēlreiz ievadot savu paroli, un katru izmaiņu pieraksta žurnālfailā.</li>
        <li>Savas tiesības noņemt nevar, lai administrators nejauši sevi neizslēgtu. Ja kāds tiek pie administratora konta un paroles, pārējo tiesības var atjaunot no servera komandrindas.</li>
        <li>Pieteikuma īpašnieku un statusu ar formu iesūtīt nevar.</li>
        <li>Administratoram ir tikai nepieciešamās tiesības: viņš var mainīt statusu, bet ne pieteikuma saturu.</li>
        <li>Ir ierobežots, cik reižu minūtē var reģistrēties, mēģināt pieteikties un iesniegt pieteikumu.</li>
        <li>Lai dzēstu kontu, parole jāievada vēlreiz.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>app/Console/Commands/MakeAdmin.php</code> – <code>handle()</code></li>
        <li><code>app/Http/Controllers/Admin/AdministratorController.php</code> – <code>store()</code>, <code>destroy()</code></li>
        <li><code>app/Models/Ticket.php</code> – <code>#[Fillable]</code></li>
        <li><code>AppServiceProvider::boot()</code> – <code>RateLimiter::for()</code>; <code>ProfileController::destroy()</code></li>
        <li><code>app/Http/Controllers/Admin/TicketController.php</code> – <code>update()</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Vienas minūtes laikā iesniedz 6 pieteikumus → sestajā reizē <strong>429</strong>.</li>
        <li>Profilā mēģini dzēst kontu ar nepareizu paroli → konts netiek izdzēsts.</li>
        <li>Kā administrators sadaļā „Administratori” ievadi lietotāja e-pastu un nepareizu paroli → tiesības netiek piešķirtas. Tāpat ar nepareizu paroli tās nevar noņemt.</li>
    </ul>
</section>

<section class="card" id="a07">
    <h2>A07: Autentifikācijas kļūdas <span class="muted">(Authentication Failures)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Parolei jābūt vismaz 12 simbolus garai, ar lielajiem un mazajiem burtiem un cipariem.</li>
        <li>Paroli, kas atrodama datu noplūdēs, nepieņem. To pārbauda servisā Have I Been Pwned, uz kuru aiziet tikai pirmie 5 paroles jaucējvērtības simboli. Ja serviss nav sasniedzams, spēkā paliek pārējie noteikumi.</li>
        <li>Pēc 5 neveiksmīgiem mēģinājumiem pieteikšanās uz minūti tiek bloķēta.</li>
        <li>Kļūdas paziņojums ir vienāds gan nepareizam e-pastam, gan nepareizai parolei.</li>
        <li>Pēc pieteikšanās tiek izveidots jauns sesijas ID, un sesija beidzas pēc 30 minūtēm bez darbības.</li>
        <li>Pēc paroles maiņas pārējās ierīces tiek atslēgtas.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>LoginController</code> – <code>store()</code>, <code>destroy()</code>; <code>RegisterController::store()</code></li>
        <li><code>AppServiceProvider::boot()</code> – <code>Password::defaults()</code></li>
        <li><code>routes/web.php</code> – <code>auth.session</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>6 reizes ievadi nepareizu paroli → parādās paziņojums par bloķēšanu.</li>
        <li>Mēģini reģistrēties ar paroli <code>Password1234</code> → to noraida, jo tā ir noplūdusi.</li>
        <li>Piesakies divos pārlūkos un vienā nomaini paroli → otrā pēc nākamā klikšķa būsi atslēgts.</li>
    </ul>
</section>

<section class="card" id="a08">
    <h2>A08: Programmatūras vai datu integritātes kļūdas <span class="muted">(Software or Data Integrity Failures)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Sīkdatnes ir šifrētas un parakstītas, tāpēc mainītu sīkdatni serveris nepieņem.</li>
        <li>Sesijas dati tiek glabāti JSON formātā, tāpēc netiek deserializēti PHP objekti.</li>
        <li>Šifrētajiem laukiem ir kontrolkods: ja vērtību datubāzē kāds izmaina, lietotne to nepieņem.</li>
        <li>No formas tiek saglabāti tikai atļautie lauki.</li>
        <li>Tiek instalētas tieši <code>composer.lock</code> norādītās pakotņu versijas, un ārēju skriptu lapās nav.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>config/session.php</code> – <code>serialization</code></li>
        <li><code>app/Models/User.php</code>, <code>app/Models/Ticket.php</code> – <code>#[Fillable]</code>, <code>casts()</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Pārlūka izstrādātāja rīkos izmaini sesijas sīkdatnes vērtību → būsi atslēgts.</li>
        <li>Testa pieteikumam izpildi <code>sqlite3 database/database.sqlite "update tickets set message='x' where id=1"</code> un atver to → redzama 500 kļūdas lapa, nevis viltoti dati.</li>
    </ul>
</section>

<section class="card" id="a09">
    <h2>A09: Drošības žurnālfailu un brīdināšanas kļūdas <span class="muted">(Security Logging &amp; Alerting Failures)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Atsevišķā žurnālfailā pieraksta reģistrāciju, pieteikšanos (arī neveiksmīgu), bloķēšanu, atteiktu piekļuvi, paroles maiņu, konta dzēšanu, kā arī lomu un statusu maiņu.</li>
        <li>Paroles un žetonus nepieraksta. Žurnālfailus glabā 90 dienas.</li>
        <li>Ja no vienas IP adreses minūtes laikā ir 10 neveiksmīgi pieteikšanās mēģinājumi, administratoriem nosūta brīdinājuma e-pastu (ne biežāk kā reizi minūtē). Lokāli e-pastu nenosūta, bet ieraksta failā <code>storage/logs/mail.log</code>.</li>
        <li>Pieteikšanās bloķēšanu pieraksta ar līmeni <code>alert</code>, un, ja iestatīts <code>LOG_SLACK_WEBHOOK_URL</code>, par to nosūta brīdinājumu arī uz Slack.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>app/Listeners/LogSecurityEvents.php</code> – <code>subscribe()</code>, <code>countFailedAttempt()</code></li>
        <li><code>app/Mail/RepeatedFailedLogins.php</code>; <code>resources/views/mail/repeated-failed-logins.blade.php</code></li>
        <li><code>bootstrap/app.php</code> – <code>withExceptions()</code></li>
        <li><code>config/logging.php</code> – kanāli <code>security</code>, <code>security_alerts</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Terminālī palaid <code>tail -f storage/logs/security-*.log</code> un ievadi nepareizu paroli → parādās ieraksts „Login failed”.</li>
        <li>Atver svešu pieteikumu → parādās ieraksts „Request refused”.</li>
        <li>Minūtes laikā 10 reizes ievadi nepareizu paroli → failā <code>storage/logs/mail.log</code> parādās e-pasts administratoram (vajag vismaz vienu administratoru).</li>
    </ul>
</section>

<section class="card" id="a10">
    <h2>A10: Izņēmuma situāciju nepareiza apstrāde <span class="muted">(Mishandling of Exceptional Conditions)</span></h2>
    <h3>Kā risks novērsts</h3>
    <ul>
        <li>Kļūdas gadījumā lietotājs redz vienkāršu kļūdas lapu bez tehniskām detaļām. Detaļas pierakstītas tikai servera žurnālfailā <code>storage/logs/laravel-*.log</code>.</li>
        <li>Ja kaut kas noiet greizi, piekļuve tiek liegta: politika pēc noklusējuma atsaka, un datus, ko nevar atšifrēt, nerāda.</li>
        <li>Kontu un tā pieteikumus dzēš vienā datubāzes operācijā (kaskādē): izdzēšas vai nu viss, vai nekas.</li>
    </ul>
    <h3>Kur tas ir kodā</h3>
    <ul>
        <li><code>resources/views/errors/</code></li>
        <li><code>.env.example</code> – <code>APP_DEBUG=false</code></li>
        <li><code>database/migrations/…_create_tickets_table.php</code> – <code>cascadeOnDelete()</code></li>
    </ul>
    <h3>Kā to pārbaudīt</h3>
    <ul>
        <li>Atver neesošu adresi, piemēram, <code>/nav-tadas-lapas</code> → parādās pašas lietotnes 404 lapa.</li>
        <li>Izmēģini A08 datubāzes pārbaudi → 500 lapā nav ne koda, ne failu ceļu, bet žurnālfailā detaļas ir.</li>
    </ul>
</section>
@endsection
