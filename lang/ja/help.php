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
            'summary' => 'データベースとファイルのアーカイブです。スケジュールまたは手動で作成し、ここから復元します。',
            'about' => 'アーカイブは、このサーバー、S3、FTP、SFTP、クラウドドライブなど、すべての保存先にコピーされます。古いアーカイブは保持ルールに従って削除され、問題があるとメールが届きます。アーカイブにはすべてのパスワードハッシュとフォームの送信内容が含まれるため、このページはスーパー管理者だけが見られます。何をどこにバックアップするかは config/atrium-backup.php と .env で設定します。',
            'steps' => [
                '「今すぐバックアップ」を押し、アーカイブが一覧に表示されるまで待ちます。',
                '「保存先」を確認します。どれも接続でき、最近のアーカイブがあるはずです。',
                '復元するには「復元…」を押し、何が変わるかを読んでから確定します。',
            ],
            'empty' => '最初のバックアップの後、アーカイブがここに表示されます。スケジュールか「今すぐバックアップ」で作成されます。',
            'related' => ['trash'],
        ],
    ],
];
