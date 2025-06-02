<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_check_user_roles()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'cashier']);
        $waiter = User::factory()->create(['role' => 'waiter']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($cashier->isCashier());
        $this->assertTrue($waiter->isWaiter());
        $this->assertEquals('customer', $customer->role);
    }

    public function test_membership_color()
    {
        $user = User::factory()->create([
            'membership_level' => 'gold'
        ]);

        $this->assertEquals('text-yellow-500', $user->getMembershipColor());
    }
}
