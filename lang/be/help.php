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
            'summary' => 'Архівы баз даных і файлаў: ствараюцца па раскладзе або ўручную і адсюль жа аднаўляюцца.',
            'about' => 'Кожны архіў капіруецца ва ўсе сховішчы: на гэты сервер, у S3, на FTP, SFTP або ў воблачны дыск. Старыя архівы выдаляюцца па правілах захоўвання, а калі нешта не так, прыходзіць ліст. Гэтую старонку бачаць толькі суперадміністратары, бо ў архіве хэшы ўсіх пароляў і ўсе заяўкі з формаў. Што і куды капіраваць, задаецца ў config/atrium-backup.php і .env.',
            'steps' => [
                'Націсніце «Стварыць копію» і пачакайце, пакуль архіў з’явіцца ў спісе.',
                'Праверце «Сховішчы»: кожнае павінна быць даступным і захоўваць свежы архіў.',
                'Каб аднавіць, націсніце «Аднавіць…» і перад пацвярджэннем прачытайце, што зменіцца.',
            ],
            'empty' => 'Архівы з’явяцца тут пасля першай копіі — па раскладзе або кнопкай «Стварыць копію».',
            'related' => ['trash'],
        ],
    ],
];
