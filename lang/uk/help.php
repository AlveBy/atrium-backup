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
            'summary' => 'Архіви баз даних і файлів: створюються за розкладом або вручну й звідси ж відновлюються.',
            'about' => 'Кожен архів копіюється в усі сховища: на цей сервер, у S3, на FTP, SFTP або в хмарний диск. Старі архіви видаляються за правилами зберігання, а коли щось не так, надходить лист. Цю сторінку бачать лише суперадміністратори, бо в архіві хеші всіх паролів і всі заявки з форм. Що й куди копіювати, задається в config/atrium-backup.php і .env.',
            'steps' => [
                'Натисніть «Створити копію» й зачекайте, поки архів з’явиться в списку.',
                'Перевірте «Сховища»: кожне має бути доступним і зберігати свіжий архів.',
                'Щоб відновити, натисніть «Відновити…» і перед підтвердженням прочитайте, що зміниться.',
            ],
            'empty' => 'Архіви з’являться тут після першої копії — за розкладом або кнопкою «Створити копію».',
            'related' => ['trash'],
        ],
    ],
];
