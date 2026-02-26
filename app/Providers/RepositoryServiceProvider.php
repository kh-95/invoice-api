<?php

namespace App\Providers;

use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Repositories\Contracts\EloquentContractRepository;
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use App\Repositories\Invoices\EloquentInvoiceRepository;
use App\Repositories\Payments\PaymentRepositoryInterface;
use App\Services\Tax\TaxService;
use App\Services\Tax\VatTaxCalculator;
use App\Services\Tax\MunicipalFeeTaxCalculator;
use App\Repositories\Payments\EloquentPaymentRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
        $this->app->bind(
            ContractRepositoryInterface::class,
            EloquentContractRepository::class
        );

        $this->app->bind(
            InvoiceRepositoryInterface::class,
            EloquentInvoiceRepository::class
        );

        $this->app->bind(
            PaymentRepositoryInterface::class,
            EloquentPaymentRepository::class
        );
        $this->app->bind(TaxService::class, function ($app) {
            return new TaxService([
                new VatTaxCalculator(),
                new MunicipalFeeTaxCalculator(),
            ]);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
