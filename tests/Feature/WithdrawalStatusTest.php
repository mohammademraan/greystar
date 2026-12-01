<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_deactivated_withdrawal_status_blocks_withdrawals(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
            'wallet_status' => 'active',
            'withdrawal_status' => 'deactive',
        ]);

        $this->actingAs($user)
            ->from(route('redemption'))
            ->post(route('redeem'), [
                'amount' => 10,
                'password' => 'wallet-password',
            ])
            ->assertRedirect(route('redemption'))
            ->assertSessionHas('error', 'Withdrawals are disabled for your account. Please contact support.');

        $this->assertDatabaseMissing('funds', [
            'user_id' => $user->id,
            'type' => 'withdrawal',
        ]);
    }
}
