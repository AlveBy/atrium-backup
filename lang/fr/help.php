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
            'summary' => 'Les archives des bases de données et des fichiers, créées selon un planning ou à la main, et restaurées d’ici.',
            'about' => 'Chaque archive est copiée vers chaque destination : ce serveur, S3, FTP, SFTP ou un stockage en ligne. Les anciennes archives sont supprimées selon les règles de conservation, et un e-mail part quand quelque chose ne va pas. Seuls les superadmins voient cette page, car une archive contient tous les hachages de mots de passe et tous les envois de formulaires. Ce qui est sauvegardé et où se règle dans config/atrium-backup.php et .env.',
            'steps' => [
                'Cliquez sur « Sauvegarder maintenant » et attendez que l’archive apparaisse dans la liste.',
                'Vérifiez les « Destinations » : chacune doit être joignable et contenir une archive récente.',
                'Pour restaurer, cliquez sur « Restaurer… » et lisez ce qui va changer avant de confirmer.',
            ],
            'empty' => 'Les archives apparaissent ici après la première sauvegarde, faite par le planning ou avec « Sauvegarder maintenant ».',
            'related' => ['trash'],
        ],
    ],
];
