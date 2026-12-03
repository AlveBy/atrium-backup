<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the backups' page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/backup',

    'pages' => [
        'backups' => [
            'summary' => 'Archiwa baz danych i plików, tworzone według harmonogramu lub ręcznie, i przywracane stąd.',
            'about' => 'Każde archiwum jest kopiowane do wszystkich lokalizacji: na ten serwer, do S3, na FTP, SFTP lub dysk w chmurze. Stare archiwa są usuwane według zasad przechowywania, a gdy coś pójdzie nie tak, wysyłany jest e-mail. Tę stronę widzą tylko superadmini, ponieważ archiwum zawiera wszystkie skróty haseł i wszystkie zgłoszenia z formularzy. Co i gdzie jest kopiowane, ustawia się w config/atrium-backup.php i w .env.',
            'steps' => [
                'Naciśnij „Utwórz kopię teraz” i poczekaj, aż archiwum pojawi się na liście.',
                'Sprawdź „Lokalizacje”: każda powinna być osiągalna i mieć niedawne archiwum.',
                'Aby przywrócić, naciśnij „Przywróć…” i przed potwierdzeniem przeczytaj, co się zmieni.',
            ],
            'empty' => 'Archiwa pojawią się tutaj po pierwszej kopii, utworzonej według harmonogramu lub przyciskiem „Utwórz kopię teraz”.',
            'related' => ['trash'],
        ],
    ],
];
