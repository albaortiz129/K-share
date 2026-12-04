<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        // PHPUnit actualiza $_ENV; Docker tambien expone los valores originales en $_SERVER.
        foreach (['APP_ENV', 'APP_CONFIG_CACHE', 'DB_CONNECTION', 'DB_DATABASE', 'DB_URL', 'CACHE_STORE', 'MAIL_MAILER', 'QUEUE_CONNECTION', 'SESSION_DRIVER'] as $clave) {
            if (array_key_exists($clave, $_ENV)) {
                $_SERVER[$clave] = $_ENV[$clave];
            }
        }

        $app = parent::createApplication();
        $config = $app->make('config');

        // Las pruebas reconstruyen la base, por lo que nunca deben apuntar a MariaDB.
        if (! $app->environment('testing') || $config->get('database.default') !== 'sqlite'
            || $config->get('database.connections.sqlite.database') !== ':memory:'
            || $config->get('database.connections.sqlite.url')) {
            throw new LogicException('Las pruebas requieren el entorno testing y SQLite en memoria.');
        }

        return $app;
    }
}
