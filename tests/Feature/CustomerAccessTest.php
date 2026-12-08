<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CustomerAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_customer_can_register_and_later_sign_in_with_their_own_password(): void
    {
        $this->post(route('store.register'), [
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@example.com',
            'password' => 'pelanggan123',
            'password_confirmation' => 'pelanggan123',
        ])->assertRedirect(route('store.account'));

        $customer = User::query()->where('email', 'pelanggan@example.com')->firstOrFail();
        $this->assertSame('customer', $customer->role);
        $this->assertAuthenticatedAs($customer);

        $this->post(route('store.logout'))->assertRedirect(route('store.home'));
        $this->assertGuest();

        $this->post(route('store.login'), [
            'email' => 'pelanggan@example.com',
            'password' => 'pelanggan123',
        ])->assertRedirect(route('store.account'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_customer_login_rejects_an_incorrect_password(): void
    {
        User::query()->create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@example.com',
            'role' => 'customer',
            'password' => 'pelanggan123',
        ]);

        $this->post(route('store.login'), [
            'email' => 'pelanggan@example.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
