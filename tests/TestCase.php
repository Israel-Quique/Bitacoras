<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        if ($this->requiresSqliteForRefreshDatabase() && !extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('pdo_sqlite is required for tests using RefreshDatabase with sqlite.');
        }

        parent::setUp();
    }

    private function requiresSqliteForRefreshDatabase(): bool
    {
        $usesRefreshDatabase = in_array(
            RefreshDatabase::class,
            class_uses_recursive(static::class),
            true
        );

        $databaseConnection = getenv('DB_CONNECTION')
            ?: ($_ENV['DB_CONNECTION'] ?? null)
            ?: ($_SERVER['DB_CONNECTION'] ?? null);

        return $usesRefreshDatabase && $databaseConnection === 'sqlite';
    }
}
