<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Testovi proveravaju HTML i JSON, pa ne traze izgradjen CSS i JS (npm run build)
        $this->withoutVite();
    }
}
