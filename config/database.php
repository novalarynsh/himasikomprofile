<?php

use Illuminate\Support\Str;

$resolveMysqlSslOptions = static function (?string $host, ?string $explicitCa = null, bool $forceSsl = false): array {
    if (!extension_loaded('pdo_mysql')) {
        return [];
    }

    $needsSsl = $forceSsl
        || !empty($explicitCa)
        || ($host !== null && str_contains($host, 'tidbcloud.com'));

    if (!$needsSsl) {
        return [];
    }

    $candidates = array_filter([
        $explicitCa,
        base_path('database/certs/isrgrootx1.pem'),
        '/etc/ssl/certs/ca-certificates.crt',
        '/etc/pki/tls/certs/ca-bundle.crt',
        '/etc/ssl/cert.pem',
    ]);

    foreach ($candidates as $caPath) {
        if (is_string($caPath) && is_file($caPath)) {
            return [
                PDO::MYSQL_ATTR_SSL_CA => $caPath,
            ];
        }
    }

    return [];
};

return [

    'default' => env('DB_CONNECTION', 'mysql'),

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DATABASE_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        // Primary database: himasikom_profile_db (Local MySQL or TiDB Cloud Serverless)
        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'himasikom_profile_db'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => 'InnoDB',
            'options' => $resolveMysqlSslOptions(
                env('DB_HOST'),
                env('MYSQL_ATTR_SSL_CA'),
                (bool) env('DB_SSL', false)
            ),
        ],

        // Secondary connection: Portal Admin shared database
        'portal_mysql' => [
            'driver' => 'mysql',
            'host' => env('PORTAL_DB_HOST', '127.0.0.1'),
            'port' => env('PORTAL_DB_PORT', '3306'),
            'database' => env('PORTAL_DB_DATABASE', 'portal_admin_db'),
            'username' => env('PORTAL_DB_USERNAME', 'root'),
            'password' => env('PORTAL_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => 'InnoDB',
            'options' => $resolveMysqlSslOptions(
                env('PORTAL_DB_HOST'),
                env('MYSQL_ATTR_SSL_CA'),
                (bool) env('PORTAL_DB_SSL', env('DB_SSL', false))
            ),
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

    ],

    'migrations' => 'migrations',

    'redis' => [
        'client' => env('REDIS_CLIENT', 'phpredis'),
        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_') . '_database_'),
        ],
        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],
        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],
    ],

];
