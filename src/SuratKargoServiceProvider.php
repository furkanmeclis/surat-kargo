<?php

namespace FurkanMeclis\SuratKargo;

use FurkanMeclis\SuratKargo\Client\SuratKargoClient;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class SuratKargoServiceProvider extends PackageServiceProvider
{
    /**
     * Configure the package
     *
     * @param Package $package
     * @return void
     */
    public function configurePackage(Package $package): void
    {
        $package
            ->name('surat-kargo')
            ->hasConfigFile('suratkargo');
    }

    /**
     * Register services
     *
     * @return void
     */
    public function register(): void
    {
        parent::register();

        $this->app->singleton('suratkargo', function ($app) {
            return new SuratKargoClient(config('suratkargo'));
        });

        $this->app->alias('suratkargo', SuratKargoClient::class);
    }
}
