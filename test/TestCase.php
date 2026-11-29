
<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
  public function createApplication()
  {
    $app = parent::createApplication();

    $connection = $app->make('db')->connection();

    if (
      !$app->environment('testing') ||
      $connection->getConfig('driver') !== 'sqlite' ||
      $connection->getDatabaseName() !== ':memory:'
    ) {
      throw new \RuntimeException(
        'Unsafe test database. Tests must use SQLite in memory.'
      );
    }

    return $app;
  }
}
