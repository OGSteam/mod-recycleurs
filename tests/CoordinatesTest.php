<?php

use PHPUnit\Framework\TestCase;

define('IN_SPYOGAME', true);
require_once __DIR__ . '/../core/phalanx.php';
require_once __DIR__ . '/../core/recyclers.php';

function log_($type, $message): void {}

final class CoordinatesTest extends TestCase
{
    protected function setUp(): void
    {
        $GLOBALS['db'] = new class {
            public array $queries = [];

            public function sql_query(string $query): string
            {
                $this->queries[] = $query;
                return $query;
            }

            public function sql_numrows(string $result): int
            {
                return 0;
            }
        };
        $GLOBALS['table_prefix'] = 'test_';
        $GLOBALS['user_data'] = ['user_name' => 'Tester'];
        $GLOBALS['server_config'] = ['num_of_systems' => 499, 'num_of_galaxies' => 9];
    }

    public function testPhalanxRangeWrapsAcrossFirstSystem(): void
    {
        add_phalanx(2, 3, 20, 3, true);

        $query = $GLOBALS['db']->queries[1];
        self::assertStringContainsString("'15'", $query);
        self::assertStringContainsString("'11'", $query);
        self::assertStringContainsString("'494'", $query);
    }

    public function testRecyclersCoordinatesStayWithinUniverse(): void
    {
        add_recyclers(0, 999, 0, 1, 50, true);

        $query = $GLOBALS['db']->queries[1];
        self::assertStringContainsString("'1', '499', '1'", $query);
    }
}
