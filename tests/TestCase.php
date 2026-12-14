<?php

namespace Concept7\FilamentDeeplTranslations\Tests;

use Concept7\FilamentDeeplTranslations\FilamentDeeplTranslationsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Support\SupportServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Factory::guessFactoryNamesUsing(
            fn (string $modelName) => 'Concept7\\FilamentDeeplTranslations\\Database\\Factories\\'.class_basename($modelName).'Factory'
        );
    }

    protected function getPackageProviders($app)
    {
        return [
            LivewireServiceProvider::class,
            SupportServiceProvider::class,
            NotificationsServiceProvider::class,
            FilamentDeeplTranslationsServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app) {}
}
