<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Database extends BaseConfig
{
    public $default = [
        'DSN'      => '',
        'hostname' => getenv('database.default.hostname') ?: 'localhost',
        'username' => getenv('database.default.username') ?: 'root',
        'password' => getenv('database.default.password') ?: '',
        'database' => getenv('database.default.database') ?: 'teacher_app',
        'DBDriver' => getenv('database.default.DBDriver') ?: 'MySQLi',
        'DBPrefix' => getenv('database.default.DBPrefix') ?: '',
        'pConnect' => false,
        'DBDebug'  => (ENVIRONMENT !== 'production'),
        'charset'  => 'utf8mb4',
        'DBCollat' => 'utf8mb4_unicode_ci',
        'swapPre'  => '',
        'encrypt'  => false,
        'compress' => false,
        'strictOn' => false,
        'port'     => 3306,
        'foreignKeys' => true,
    ];

    public $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',
        'pConnect'    => false,
        'DBDebug'     => (ENVIRONMENT !== 'production'),
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => false,
        'port'        => 3306,
        'foreignKeys' => true,
    ];
}
