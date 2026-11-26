<?php

namespace Tests\Feature;

use Illuminate\Routing\Route;
use Tests\TestCase;

class SecurityBaselineTest extends TestCase
{
    /** @dataProvider protectedRouteProvider */
    public function test_sensitive_routes_require_authentication_and_authorization(
        string $routeName,
        bool $adminOnly
    ): void {
        /** @var Route $route */
        $route = app('router')->getRoutes()->getByName($routeName);

        $this->assertNotNull($route, "Route [{$routeName}] is missing.");

        $middleware = $route->gatherMiddleware();
        $this->assertContains('auth', $middleware, "Route [{$routeName}] must require authentication.");

        if ($adminOnly) {
            $this->assertContains('can:admin-access', $middleware, "Route [{$routeName}] must require admin access.");
        }
    }

    public static function protectedRouteProvider(): array
    {
        return [
            'assign roles' => ['assign.roles', true],
            'update roles' => ['update.roles', true],
            'delete roles' => ['delete.roles', true],
            'view roles' => ['view.user.roles', true],
            'module permissions' => ['module_permission', true],
            'change password' => ['change/password/db', false],
            'document approval' => ['/document/satisfied', false],
        ];
    }

    public function test_logout_is_not_available_via_get(): void
    {
        $matchingRoutes = collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn (Route $route) => $route->uri() === 'logout');

        $this->assertNotEmpty($matchingRoutes);
        $this->assertTrue($matchingRoutes->every(
            fn (Route $route) => ! in_array('GET', $route->methods(), true)
        ));
    }

    public function test_responses_include_baseline_security_headers(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
