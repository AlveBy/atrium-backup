<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Backup\Tests\Unit;

use Atrium\Backup\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The site database of the suite: checkouts share one MySQL and PostgreSQL
 * server, so its name has to belong to the run.
 */
final class SiteDatabaseNameTest extends TestCase
{
    public static function names(): array
    {
        return [
            'of a bin/ci run' => ['atrium_ci_8232_backup', 'atrium_ci_8232_backup_site'],
            'of another run' => ['atrium_ci_8233_backup', 'atrium_ci_8233_backup_site'],
            'exactly 63 bytes with the suffix' => [str_repeat('a', 58), str_repeat('a', 58).'_site'],
            'one byte too long' => [str_repeat('a', 59), str_repeat('a', 49).'_f174c084_site'],
            'as long as MySQL allows' => [str_repeat('a', 64), str_repeat('a', 49).'_ecdb66a0_site'],
        ];
    }

    #[DataProvider('names')]
    public function test_the_site_database_is_named_after_the_database_of_the_run(string $database, string $expected): void
    {
        $this->assertSame($expected, self::siteDatabaseName($database));
    }

    public function test_long_names_that_differ_only_at_the_end_stay_apart(): void
    {
        $first = self::siteDatabaseName(str_repeat('a', 60).'_1');
        $second = self::siteDatabaseName(str_repeat('a', 60).'_2');

        $this->assertNotSame($first, $second);
        $this->assertSame([63, 63], [strlen($first), strlen($second)]);
    }

    public static function servers(): array
    {
        return ['mysql' => ['mysql'], 'mariadb' => ['mariadb'], 'pgsql' => ['pgsql']];
    }

    #[DataProvider('servers')]
    public function test_on_a_server_the_site_is_a_second_database_with_the_same_login(string $driver): void
    {
        $default = ['driver' => $driver, 'host' => 'db.test', 'username' => 'atrium', 'database' => 'atrium_ci_8232_backup'];

        $this->assertSame([...$default, 'database' => 'atrium_ci_8232_backup_site'], $this->siteConnection($default));
    }

    public function test_on_sqlite_the_site_is_a_file_in_the_folder_of_the_test(): void
    {
        $site = $this->siteConnection(['driver' => 'sqlite', 'database' => ':memory:']);

        $this->assertSame($this->dir.'/site.sqlite', $site['database']);
    }
}
