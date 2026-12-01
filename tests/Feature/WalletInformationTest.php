<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_both_statuses_deactivated_cannot_bind_a_wallet(): void
    {
        $user = User::factory()->create([
            'status' => 'deactive',
            'wallet_status' => 'deactive',
        ]);

        $this->actingAs($user)
            ->get(route('wallet-information'))
            ->assertOk()
            ->assertSee('Wallet binding is disabled while your account and wallet statuses are both deactivated.')
            ->assertDontSee('name="vallet-address"', false);

        $this->post(route('wallet-information.save'), [
            'vallet-address' => 'wallet-address',
            'phone-number' => '15555550199',
            'currency' => 'USDT',
            'blockchain' => 'ERC20',
        ])
            ->assertRedirect(route('wallet-information'))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('user_vallets', ['user_id' => $user->id]);
    }

    public function test_user_status_alone_does_not_block_wallet_binding(): void
    {
        $user = User::factory()->create([
            'status' => 'deactive',
            'wallet_status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('wallet-information'))
            ->assertOk()
            ->assertSee('name="vallet-address"', false);
    }
}
