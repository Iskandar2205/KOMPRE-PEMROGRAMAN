<?php

namespace Config;

use CodeIgniter\Database\Config;

/**
 * Database Configuration
 */
class Database extends Config
{
    /**
     * Directory for Migrations and Seeds.
     */
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    /**
     * Default database group.
     */
    public string $defaultGroup = 'default';

    /**
     * Main database connection.
     *
     * Docker MySQL Configuration.
     *
     * @var array<string, mixed>
     */
    public array $default = [
        'DSN'          => '',
        'hostname'     => 'db',
        'username'     => 'kantinku_user',
        'password'     => 'kantinku_password',
        'database'     => 'kantinku_db',
        'DBDriver'     => 'MySQLi',
        'DBPrefix'     => '',
        'pConnect'     => false,
        'DBDebug'      => true,
        'charset'      => 'utf8mb4',
        'DBCollat'     => 'utf8mb4_general_ci',
        'swapPre'      => '',
        'encrypt'      => false,
        'compress'     => false,
        'strictOn'     => false,
        'failover'     => [],
        'port'         => 3306,
        'numberNative' => false,
        'foundRows'    => false,

        'dateFormat'   => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    /**
     * Database connection for PHPUnit testing.
     *
     * @var array<string, mixed>
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => true,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'synchronous' => null,

        'dateFormat'  => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    /**
     * Constructor.
     */
    public function __construct()
    {
        parent::__construct();

        // Read Docker environment variables
        $this->default['hostname'] = env(
            'database.default.hostname',
            'db'
        );

        $this->default['username'] = env(
            'database.default.username',
            'kantinku_user'
        );

        $this->default['password'] = env(
            'database.default.password',
            'kantinku_password'
        );

        $this->default['database'] = env(
            'database.default.database',
            'kantinku_db'
        );

        $this->default['DBDriver'] = env(
            'database.default.DBDriver',
            'MySQLi'
        );

        $this->default['port'] = (int) env(
            'database.default.port',
            3306
        );

        // Use testing database for PHPUnit
        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
