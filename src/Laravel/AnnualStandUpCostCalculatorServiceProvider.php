<?php

declare(strict_types=1);

namespace URLCV\AnnualStandUpCost\Laravel;

use Illuminate\Support\ServiceProvider;

/**
 * Laravel service provider for the Annual Stand-up Cost Calculator package.
 * Loads Blade views for the frontend Alpine.js tool.
 */
class AnnualStandUpCostCalculatorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'annual-stand-up-cost');
    }
}
