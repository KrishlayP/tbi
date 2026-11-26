<?php

namespace Tests\Feature\Incubation;

use App\Http\Controllers\Incubation\AchievementController;
use App\Http\Controllers\Incubation\AgreementController;
use App\Http\Controllers\Incubation\CompanyProfileController;
use App\Http\Controllers\Incubation\DashboardReadController;
use App\Http\Controllers\Incubation\FinancialController;
use App\Http\Controllers\Incubation\FounderController;
use App\Http\Controllers\Incubation\StartupDocumentController;
use Illuminate\Routing\Route;
use Tests\TestCase;

class DashboardArchitectureTest extends TestCase
{
    /** @dataProvider modularRouteProvider */
    public function test_dashboard_routes_use_focused_controllers(
        string $routeName,
        string $controller
    ): void {
        /** @var Route|null $route */
        $route = app('router')->getRoutes()->getByName($routeName);

        $this->assertNotNull($route, "Route [{$routeName}] is missing.");
        $this->assertStringStartsWith($controller.'@', $route->getActionName());
        $this->assertContains('auth', $route->gatherMiddleware());
    }

    public static function modularRouteProvider(): array
    {
        return [
            'dashboard read' => ['viewForCompanyDetails', DashboardReadController::class],
            'achievement' => ['form/addAward', AchievementController::class],
            'documents' => ['form/uploadStartupDocuments', StartupDocumentController::class],
            'balance sheet' => ['form/uploadBalancesheet', StartupDocumentController::class],
            'financials' => ['form/addFunding', FinancialController::class],
            'founder' => ['form/editFounderProfile', FounderController::class],
            'company' => ['form/editCompanyProfile', CompanyProfileController::class],
            'agreements' => ['/submit-agreements', AgreementController::class],
            'grant upload' => ['/grant-agreement/upload', AgreementController::class],
        ];
    }

    public function test_legacy_dashboard_controller_has_been_retired(): void
    {
        $this->assertFileDoesNotExist(app_path('Http/Controllers/IncubationDashboardController.php'));
    }
}
