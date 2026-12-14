<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        // Security: many controllers put route parameters straight into raw SQL.
        // Restrict what these parameters may contain so quotes/parentheses/spaces
        // (needed for SQL injection) can never reach the controllers.
        foreach (['startDate', 'endDate', 'sdate', 'edate', 'month', 'year'] as $name) {
            Route::pattern($name, '[A-Za-z0-9\-\/:]+');
        }
        foreach (['employeeID', 'employeeId', 'branchID', 'supplierID', 'customerID'] as $name) {
            Route::pattern($name, '[0-9]+');
        }
        foreach ([
            'warehouseId', 'productId', 'productID', 'typeId', 'categoryId', 'subCategoryId',
            'sectionId', 'sectionID', 'lineId', 'designationId', 'departmentId', 'statusId',
            'employeeCode', 'pdf', 'invoiceNo', 'voucherNo', 'voucherType',
        ] as $name) {
            Route::pattern($name, '[A-Za-z0-9_\-\.]+');
        }

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
