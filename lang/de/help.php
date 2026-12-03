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
            'summary' => 'Archive der Datenbanken und Dateien, nach Zeitplan oder von Hand erstellt und von hier aus wiederhergestellt.',
            'about' => 'Jedes Archiv wird an jeden Speicherort kopiert: diesen Server, S3, FTP, SFTP oder einen Cloud-Speicher. Alte Archive werden nach den Aufbewahrungsregeln entfernt, und wenn etwas nicht stimmt, geht eine E-Mail raus. Nur Superadmins sehen diese Seite, denn ein Archiv enthält alle Passwort-Hashes und Formulareinsendungen. Was wohin gesichert wird, steht in config/atrium-backup.php und .env.',
            'steps' => [
                'Klicken Sie auf „Jetzt sichern“ und warten Sie, bis das Archiv in der Liste erscheint.',
                'Prüfen Sie die „Speicherorte“: Jeder sollte erreichbar sein und ein aktuelles Archiv enthalten.',
                'Zum Wiederherstellen klicken Sie auf „Wiederherstellen…“ und lesen vor dem Bestätigen, was sich ändern wird.',
            ],
            'empty' => 'Archive erscheinen hier nach der ersten Sicherung, ob nach Zeitplan oder mit „Jetzt sichern“.',
            'related' => ['trash'],
        ],
    ],
];
