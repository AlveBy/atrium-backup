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
            'summary' => 'Arquivos de backup dos bancos de dados e dos arquivos, feitos por agendamento ou à mão, e restaurados daqui.',
            'about' => 'Cada backup é copiado para todos os destinos: este servidor, S3, FTP, SFTP ou um drive na nuvem. Os backups antigos são removidos pelas regras de retenção, e um e-mail é enviado quando algo dá errado. Só superadmins veem esta página, porque um backup contém todos os hashes de senha e todos os envios de formulários. O que é copiado e para onde é definido em config/atrium-backup.php e em .env.',
            'steps' => [
                'Clique em “Fazer backup agora” e espere o backup aparecer na lista.',
                'Confira “Destinos”: cada um deve estar acessível e ter um backup recente.',
                'Para restaurar, clique em “Restaurar…” e leia o que vai mudar antes de confirmar.',
            ],
            'empty' => 'Os backups aparecem aqui depois do primeiro, feito pelo agendamento ou com “Fazer backup agora”.',
            'related' => ['trash'],
        ],
    ],
];
