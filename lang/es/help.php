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
            'summary' => 'Archivos de copia de las bases de datos y los ficheros, hechos según un calendario o a mano, y restaurados desde aquí.',
            'about' => 'Cada copia se envía a todos los destinos: este servidor, S3, FTP, SFTP o un almacenamiento en la nube. Las copias antiguas se eliminan según las reglas de conservación, y se envía un correo cuando algo va mal. Solo los superadmins ven esta página, porque una copia contiene todos los hashes de contraseñas y todos los envíos de formularios. Qué se copia y dónde se define en config/atrium-backup.php y .env.',
            'steps' => [
                'Pulse «Hacer copia ahora» y espere a que la copia aparezca en la lista.',
                'Revise los «Destinos»: cada uno debe estar accesible y guardar una copia reciente.',
                'Para restaurar, pulse «Restaurar…» y lea lo que va a cambiar antes de confirmar.',
            ],
            'empty' => 'Las copias aparecen aquí tras la primera, hecha por el calendario o con «Hacer copia ahora».',
            'related' => ['trash'],
        ],
    ],
];
