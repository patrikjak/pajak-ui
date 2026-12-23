<?php

declare(strict_types=1);

return [

    'common' => [
        'dismiss' => 'Zavrieť',
        'apply' => 'Použiť',
        'clear' => 'Vymazať',
        'copy' => 'Kopírovať',
        'cancel' => 'Zrušiť',
    ],

    'form' => [
        'optional' => 'nepovinné',
        'submit' => 'Odoslať',
        'select' => [
            'placeholder' => 'Vyberte možnosť',
            'search_placeholder' => 'Hľadať…',
        ],
        'password' => [
            'label' => 'Heslo',
            'confirmation_label' => 'Potvrďte heslo',
            'show' => 'Zobraziť heslo',
            'hide' => 'Skryť heslo',
        ],
        'otp' => [
            'label' => 'Overovací kód',
            'digit' => 'Číslica :number z :total',
        ],
        'file' => [
            'placeholder' => 'Žiadny súbor nevybraný',
        ],
        'dropzone' => [
            'title' => 'Presuňte súbory sem alebo kliknite na nahratie',
            'sub' => 'Podporuje akýkoľvek typ súboru',
            'aria_label' => 'Nahrať súbory',
            'remove' => 'Odstrániť súbor',
        ],
        'avatar' => [
            'upload' => 'Nahrať fotku',
            'remove' => 'Odstrániť',
        ],
        'image_grid' => [
            'add' => 'Pridať obrázok',
            'remove' => 'Odstrániť obrázok',
        ],
        'repeater' => [
            'add' => 'Pridať položku',
            'remove' => 'Odstrániť',
            'row_added' => 'Riadok pridaný',
            'row_removed' => 'Riadok odstránený',
        ],
    ],

    'command_palette' => [
        'search' => 'Hľadať…',
        'placeholder' => 'Hľadať stránky a akcie…',
        'empty' => 'Nič sa nenašlo.',
    ],

    'stepper' => [
        'step_of' => 'Krok :current z :total',
    ],

    'error_page' => [
        'label' => 'Chyba :code',
        '404' => [
            'title' => 'Stránka nenájdená',
            'description' => 'Stránka, ktorú hľadáte, bola presunutá, odstránená alebo nikdy neexistovala. Skontrolujte adresu URL alebo sa vráťte na hlavnú stránku.',
        ],
        '500' => [
            'title' => 'Niečo sa pokazilo',
            'description' => 'Stránku sa nepodarilo načítať pre neočakávanú chybu na našej strane. Skúste ju o chvíľu obnoviť.',
        ],
        '403' => [
            'title' => 'Prístup zamietnutý',
            'description' => 'Nemáte oprávnenie zobraziť túto stránku. Ak si myslíte, že ide o chybu, kontaktujte správcu účtu alebo podporu.',
        ],
        '401' => [
            'title' => 'Relácia vypršala',
            'description' => 'Vaša relácia vypršala z bezpečnostných dôvodov. Ak chcete pokračovať, prihláste sa znova.',
        ],
        '503' => [
            'title' => 'Hneď sa vrátime',
            'description' => 'Stránka je dočasne nedostupná pre údržbu. Skúste to znova o chvíľu.',
        ],
    ],

    'calendar' => [
        'placeholder' => 'Vyberte dátum',
        'range_placeholder' => 'Vyberte rozsah',
        'today' => 'Dnes',
        'prev_month' => 'Predchádzajúci mesiac',
        'next_month' => 'Ďalší mesiac',
        'time' => 'Čas',
        'start_time' => 'Čas začiatku',
        'end_time' => 'Čas konca',
        'dialog_label' => 'Výber dátumu',
        'trigger_label' => 'Otvoriť výber dátumu',
    ],

    'color_picker' => [
        'choose' => 'Vybrať farbu',
        'panel' => 'Výber farby',
        'area' => 'Sýtosť a jas',
        'hue' => 'Odtieň',
    ],

];
