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
            'summary' => 'Maʼlumotlar bazalari va fayllar arxivlari: jadval boʻyicha yoki qoʻlda yaratiladi va shu yerdan tiklanadi.',
            'about' => 'Har bir arxiv barcha saqlash joylariga nusxalanadi: shu serverga, S3, FTP, SFTP yoki bulutli diskka. Eski arxivlar saqlash qoidalari boʻyicha oʻchiriladi, biror narsa notoʻgʻri boʻlsa, xat keladi. Bu sahifani faqat superadministratorlar koʻradi, chunki arxivda barcha parol xeshlari va formalardan kelgan arizalar bor. Nima va qayerga nusxalanishi config/atrium-backup.php va .env fayllarida belgilanadi.',
            'steps' => [
                '«Nusxa yaratish» tugmasini bosing va arxiv roʻyxatda paydo boʻlguncha kuting.',
                '«Saqlash joylari»ni tekshiring: har biri ochiq boʻlishi va yangi arxivni saqlashi kerak.',
                'Tiklash uchun «Tiklash…» tugmasini bosing va tasdiqlashdan oldin nima oʻzgarishini oʻqing.',
            ],
            'empty' => 'Arxivlar birinchi nusxadan keyin shu yerda paydo boʻladi — jadval boʻyicha yoki «Nusxa yaratish» tugmasi bilan.',
            'related' => ['trash'],
        ],
    ],
];
