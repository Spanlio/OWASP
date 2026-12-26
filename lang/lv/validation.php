<?php

return [
    'required' => 'Lauks ":attribute" ir obligāts.',
    'string' => 'Laukam ":attribute" jābūt tekstam.',
    'email' => 'Ievadi derīgu e-pasta adresi.',
    'unique' => 'Šāds ":attribute" jau ir aizņemts.',
    'confirmed' => 'Paroles nesakrīt.',
    'current_password' => 'Nepareiza parole.',
    'alpha_dash' => 'Laukā ":attribute" drīkst būt tikai burti bez garumzīmēm (a–z), cipari, "-" un "_".',
    'regex' => 'Lauka ":attribute" formāts nav derīgs.',
    'enum' => 'Izvēlētā vērtība laukā ":attribute" nav derīga.',
    'min' => ['string' => 'Laukā ":attribute" jābūt vismaz :min simboliem.'],
    'max' => ['string' => 'Laukā ":attribute" drīkst būt ne vairāk kā :max simboli.'],
    'password' => [
        'mixed' => 'Parolē jābūt gan lielajiem, gan mazajiem burtiem.',
        'numbers' => 'Parolē jābūt vismaz vienam ciparam.',
        'uncompromised' => 'Šī parole ir atrasta datu noplūdēs. Izvēlies citu.',
    ],
    'attributes' => [
        'username' => 'lietotājvārds',
        'email' => 'e-pasts',
        'password' => 'parole',
        'current_password' => 'pašreizējā parole',
        'delete_password' => 'parole',
        'phone' => 'tālrunis',
        'subject' => 'temats',
        'priority' => 'prioritāte',
        'message' => 'ziņojums',
        'status' => 'statuss',
    ],
];
