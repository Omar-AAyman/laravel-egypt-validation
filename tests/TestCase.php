<?php

namespace OmarAyman\EgyptValidation\Tests;

use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use OmarAyman\EgyptValidation\EgyptValidationServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-06-15');
        CarbonImmutable::setTestNow('2026-06-15');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [EgyptValidationServiceProvider::class];
    }
}
