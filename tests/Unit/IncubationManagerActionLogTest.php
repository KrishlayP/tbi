<?php

namespace Tests\Unit;

use App\Http\Controllers\IncubationController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Mockery;
use ReflectionMethod;
use Tests\TestCase;

class IncubationManagerActionLogTest extends TestCase
{
    public function test_successful_manager_action_uses_the_requested_log_format(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->name = 'Test Manager';
        $roles = Mockery::mock();
        $roles->shouldReceive('where')->once()->with('name', 'Incubation Manager')->andReturnSelf();
        $roles->shouldReceive('exists')->once()->andReturn(true);
        $user->shouldReceive('roles')->once()->andReturn($roles);

        Auth::shouldReceive('user')->once()->andReturn($user);
        Log::shouldReceive('info')->once()->with(Mockery::on(function ($message) {
            return preg_match(
                '/^Incubation Manager: Test Manager -> Date: \d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2} -> Action: approve -> Application ID: 123 -> Status: successful$/',
                $message
            ) === 1;
        }));

        $method = new ReflectionMethod(IncubationController::class, 'logIncubationManagerSuccess');
        $method->invoke(new IncubationController(), 'approve', 123);
    }

    public function test_non_manager_action_is_not_logged(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $roles = Mockery::mock();
        $roles->shouldReceive('where')->once()->with('name', 'Incubation Manager')->andReturnSelf();
        $roles->shouldReceive('exists')->once()->andReturn(false);
        $user->shouldReceive('roles')->once()->andReturn($roles);

        Auth::shouldReceive('user')->once()->andReturn($user);
        Log::spy();

        $method = new ReflectionMethod(IncubationController::class, 'logIncubationManagerSuccess');
        $method->invoke(new IncubationController(), 'approve', 123);

        Log::shouldNotHaveReceived('info');
    }
}
