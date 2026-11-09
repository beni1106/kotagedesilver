<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Layout publik memakai @vite(); di test belum ada hasil build (public/build/manifest.json).
        $this->withoutVite();
    }
}
