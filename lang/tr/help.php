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
            'summary' => 'Veritabanlarının ve dosyaların arşivleri; zamanlamayla veya elle oluşturulur, buradan geri yüklenir.',
            'about' => 'Her arşiv tüm hedeflere kopyalanır: bu sunucu, S3, FTP, SFTP veya bir bulut sürücü. Eski arşivler saklama kurallarına göre kaldırılır ve bir sorun olduğunda e-posta gönderilir. Bir arşiv tüm parola karmalarını ve form gönderimlerini içerdiği için bu sayfayı yalnızca süper yöneticiler görür. Neyin nereye yedekleneceği config/atrium-backup.php ve .env dosyalarında ayarlanır.',
            'steps' => [
                '“Şimdi yedekle” düğmesine basın ve arşivin listede görünmesini bekleyin.',
                '“Hedefler” bölümünü kontrol edin: her birine erişilebilmeli ve yakın tarihli bir arşiv bulunmalı.',
                'Geri yüklemek için “Geri yükle…” düğmesine basın ve onaylamadan önce neyin değişeceğini okuyun.',
            ],
            'empty' => 'Arşivler, zamanlamayla ya da “Şimdi yedekle” ile yapılan ilk yedeklemeden sonra burada görünür.',
            'related' => ['trash'],
        ],
    ],
];
