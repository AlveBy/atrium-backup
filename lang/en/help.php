<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the backups' page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/backup',

    'pages' => [
        'backups' => [
            'summary' => 'Archives of the databases and files, made on a schedule or by hand, and restored from here.',
            'about' => 'Each archive is copied to every destination: this server, S3, FTP, SFTP or a cloud drive. Old archives are removed by the retention rules, and an e-mail goes out when something is wrong. Only superadmins see this page, because an archive holds every password hash and form submission. What is backed up and where is set in config/atrium-backup.php and .env.',
            'steps' => [
                'Press Back up now and wait for the archive to appear in the list.',
                'Check Destinations: each should be reachable and hold a recent archive.',
                'To restore, press Restore… and read what will change before you confirm.',
            ],
            'empty' => 'Archives appear here after the first backup, made by the schedule or with Back up now.',
            'related' => ['trash'],
        ],
    ],
];
