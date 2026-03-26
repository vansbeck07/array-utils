<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Vansbeck07\Arr;

/**
 * @todo The tests need works
 */
class UnitTest extends TestCase
{
    public function testExample(): void
    {
        $configArray = [
            'default' => [
                'driver'   => 'mysql',
                'host'     => 'localhost',
                'user'     => 'root',
                'password' => '',
                'dbname'   => 'test',
            ],

            'production' => [
                'driver'   => 'mysql',
                'host'     => 'localhost',
                'user'     => 'root',
                'password' => '',
                'dbname'   => 'production',
            ],
        ];

        $this->assertEquals('root', Arr::multiKeyGet('default.user', $configArray));
        $this->assertEquals('test', Arr::multiKeyGet('default.dbname', $configArray));

        $configArray = Arr::multiKeySet('default.dbname', 'development', $configArray);
        $this->assertEquals('development', Arr::multiKeyGet('default.dbname', $configArray));

        $configArray = Arr::multiKeyRemove('default.host', $configArray);
        $this->assertEquals(null, Arr::multiKeyGet('default.host', $configArray));
    }
}
