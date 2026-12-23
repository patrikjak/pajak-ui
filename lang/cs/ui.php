<?php

declare(strict_types=1);

return [

    'common' => [
        'dismiss' => 'Zavřít',
        'apply' => 'Použít',
        'clear' => 'Vymazat',
        'copy' => 'Kopírovat',
        'cancel' => 'Zrušit',
    ],

    'form' => [
        'optional' => 'nepovinné',
        'submit' => 'Odeslat',
        'select' => [
            'placeholder' => 'Vyberte možnost',
            'search_placeholder' => 'Hledat…',
        ],
        'password' => [
            'label' => 'Heslo',
            'confirmation_label' => 'Potvrďte heslo',
            'show' => 'Zobrazit heslo',
            'hide' => 'Skrýt heslo',
        ],
        'otp' => [
            'label' => 'Ověřovací kód',
            'digit' => 'Číslice :number z :total',
        ],
        'file' => [
            'placeholder' => 'Žádný soubor nevybrán',
        ],
        'dropzone' => [
            'title' => 'Přetáhněte soubory sem nebo klikněte pro nahrání',
            'sub' => 'Podporuje jakýkoli typ souboru',
            'aria_label' => 'Nahrát soubory',
            'remove' => 'Odebrat soubor',
        ],
        'avatar' => [
            'upload' => 'Nahrát fotku',
            'remove' => 'Odebrat',
        ],
        'image_grid' => [
            'add' => 'Přidat obrázek',
            'remove' => 'Odebrat obrázek',
        ],
        'repeater' => [
            'add' => 'Přidat položku',
            'remove' => 'Odebrat',
            'row_added' => 'Řádek přidán',
            'row_removed' => 'Řádek odebrán',
        ],
    ],

    'command_palette' => [
        'search' => 'Hledat…',
        'placeholder' => 'Hledat stránky a akce…',
        'empty' => 'Nic nenalezeno.',
    ],

    'stepper' => [
        'step_of' => 'Krok :current z :total',
    ],

    'error_page' => [
        'label' => 'Chyba :code',
        '404' => [
            'title' => 'Stránka nenalezena',
            'description' => 'Stránka, kterou hledáte, byla přesunuta, odstraněna nebo nikdy neexistovala. Zkontrolujte adresu URL nebo se vraťte na hlavní stránku.',
        ],
        '500' => [
            'title' => 'Něco se pokazilo',
            'description' => 'Stránku se nepodařilo načíst kvůli neočekávané chybě na naší straně. Zkuste ji za chvíli obnovit.',
        ],
        '403' => [
            'title' => 'Přístup zamítnut',
            'description' => 'Nemáte oprávnění zobrazit tuto stránku. Pokud si myslíte, že jde o chybu, kontaktujte správce účtu nebo podporu.',
        ],
        '401' => [
            'title' => 'Relace vypršela',
            'description' => 'Vaše relace vypršela z bezpečnostních důvodů. Chcete-li pokračovat, přihlaste se znovu.',
        ],
        '503' => [
            'title' => 'Hned se vrátíme',
            'description' => 'Stránka je dočasně nedostupná kvůli údržbě. Zkuste to znovu za chvíli.',
        ],
    ],

    'calendar' => [
        'placeholder' => 'Vyberte datum',
        'range_placeholder' => 'Vyberte rozsah',
        'today' => 'Dnes',
        'prev_month' => 'Předchozí měsíc',
        'next_month' => 'Další měsíc',
        'time' => 'Čas',
        'start_time' => 'Čas začátku',
        'end_time' => 'Čas konce',
        'dialog_label' => 'Výběr data',
        'trigger_label' => 'Otevřít výběr data',
    ],

    'color_picker' => [
        'choose' => 'Vybrat barvu',
        'panel' => 'Výběr barvy',
        'area' => 'Sytost a jas',
        'hue' => 'Odstín',
    ],

];
