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
            'summary' => '数据库和文件的归档，按计划或手动创建，并可在这里恢复。',
            'about' => '每个归档都会复制到所有存储位置：本服务器、S3、FTP、SFTP 或云盘。旧归档会按保留规则删除，出现问题时会发送电子邮件。由于归档包含所有密码哈希和表单提交内容，只有超级管理员能看到此页面。备份哪些内容、存到哪里，在 config/atrium-backup.php 和 .env 中设置。',
            'steps' => [
                '点击“立即备份”，等待归档出现在列表中。',
                '检查“存储位置”：每个位置都应可以访问，并保存有最近的归档。',
                '要恢复，请点击“恢复…”，确认前先阅读将会发生哪些变化。',
            ],
            'empty' => '第一次备份后，归档会显示在这里，由计划任务或“立即备份”创建。',
            'related' => ['trash'],
        ],
    ],
];
