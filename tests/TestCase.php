<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Les tests vident la base : refuser tout ce qui n'est pas une base de test.
    // Vérifié ici, avant que RefreshDatabase n'agisse.
    public function createApplication()
    {
        $app = parent::createApplication();
        $connexion = $app['config']['database.default'];
        $base = (string) $app['config']["database.connections.$connexion.database"];

        if (! str_ends_with($base, '_test')) {
            throw new \RuntimeException("Tests refusés : la base « $base » ne finit pas par _test.");
        }

        return $app;
    }
}
