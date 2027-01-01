No vienas IP adreses vienas minūtes laikā saņemti {{ $attempts }} neveiksmīgi pieteikšanās mēģinājumi.

IP adrese: {{ $ip }}
Laiks: {{ now()->format('d.m.Y H:i') }}
Lietotne: {{ config('app.name') }}

Iespējams, kāds mēģina uzminēt paroles. Sīkāka informācija ir servera failā storage/logs/security-*.log.
