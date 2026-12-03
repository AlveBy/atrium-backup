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
            'summary' => 'Archivi dei database e dei file, creati in automatico o a mano, e ripristinati da qui.',
            'about' => 'Ogni archivio viene copiato in tutte le destinazioni: questo server, S3, FTP, SFTP o un cloud. Gli archivi vecchi vengono rimossi secondo le regole di conservazione, e quando qualcosa va storto parte un’e-mail. Solo i superadmin vedono questa pagina, perché un archivio contiene tutti gli hash delle password e tutti gli invii dei moduli. Cosa salvare e dove si imposta in config/atrium-backup.php e in .env.',
            'steps' => [
                'Premi «Esegui backup ora» e attendi che l’archivio compaia nell’elenco.',
                'Controlla «Destinazioni»: ognuna deve essere raggiungibile e contenere un archivio recente.',
                'Per ripristinare, premi «Ripristina…» e leggi cosa cambierà prima di confermare.',
            ],
            'empty' => 'Gli archivi compaiono qui dopo il primo backup, creato in automatico o con «Esegui backup ora».',
            'related' => ['trash'],
        ],
    ],
];
