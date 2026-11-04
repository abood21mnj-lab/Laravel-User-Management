<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_created_with_a_hashed_password(): void
    {
        $response = $this->post(route('users.store'), [
            'name' => 'Ahmad Ali',
            'email' => 'ahmad@example.com',
            'phone' => '+962 79 123 4567',
            'password' => 'Password123',
        ]);

        $user = User::query()->where('email', 'ahmad@example.com')->firstOrFail();

        $response->assertRedirectToRoute('users.index');
        $this->assertTrue(password_verify('Password123', $user->password));
        $this->assertNotSame('Password123', $user->password);
    }

    public function test_update_allows_the_current_email_and_phone_but_rejects_another_user(): void
    {
        $user = User::factory()->create([
            'email' => 'ahmad@example.com',
            'phone' => '0791111111',
        ]);
        $otherUser = User::factory()->create([
            'email' => 'ali@example.com',
            'phone' => '0792222222',
        ]);

        $sameValuesResponse = $this->put(route('users.update', $user), [
            'name' => 'Updated Ahmad',
            'email' => $user->email,
            'phone' => $user->phone,
        ]);

        $duplicateValuesResponse = $this->from(route('users.edit', $user))
            ->put(route('users.update', $user), [
                'name' => 'Updated Ahmad',
                'email' => $otherUser->email,
                'phone' => $otherUser->phone,
            ]);

        $sameValuesResponse->assertRedirectToRoute('users.show', ['user' => $user]);
        $duplicateValuesResponse
            ->assertRedirect(route('users.edit', $user))
            ->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_user_can_be_banned_and_unbanned_as_separate_operations(): void
    {
        $user = User::factory()->create();

        $banResponse = $this->post(route('users.ban', $user), [
            'ban_reason' => 'Repeated policy violations',
        ]);

        $user->refresh();

        $banResponse->assertRedirectToRoute('users.show', ['user' => $user]);
        $this->assertSame('banned', $user->status);
        $this->assertSame('Repeated policy violations', $user->ban_reason);
        $this->assertNotNull($user->banned_at);

        $unbanResponse = $this->patch(route('users.unban', $user));

        $user->refresh();

        $unbanResponse->assertRedirectToRoute('users.show', ['user' => $user]);
        $this->assertSame('active', $user->status);
        $this->assertNull($user->ban_reason);
        $this->assertNull($user->banned_at);
    }

    public function test_invalid_filters_are_rejected_and_valid_filters_are_preserved(): void
    {
        $invalidResponse = $this->get(route('users.index', [
            'status' => 'unknown',
            'per_page' => 1000,
        ]));

        $invalidResponse
            ->assertRedirectToRoute('users.index')
            ->assertSessionHas('error', 'Invalid search or pagination parameters.');

        $validResponse = $this->get(route('users.index', [
            'search' => 'Ahmad',
            'status' => 'banned',
            'per_page' => 20,
            'page' => 2,
        ]));

        $validResponse
            ->assertOk()
            ->assertViewHas('users');
        $this->assertSame('Ahmad', $validResponse->viewData('search'));
        $this->assertSame('banned', $validResponse->viewData('status'));
        $this->assertSame(20, $validResponse->viewData('perPage'));
        $this->assertSame(2, $validResponse->viewData('users')->currentPage());
    }

    public function test_search_matches_users_starting_with_the_entered_text(): void
    {
        $matchingUser = User::factory()->create(['name' => 'Ahmad Ali']);
        User::factory()->create(['name' => 'Mohammad Ali']);

        $response = $this->get(route('users.index', ['search' => 'Ahm']));

        $response->assertOk();
        $this->assertTrue(
            $response->viewData('users')->getCollection()->contains($matchingUser)
        );
        $this->assertCount(1, $response->viewData('users')->getCollection());
    }

    public function test_password_is_not_exposed_on_the_user_details_page(): void
    {
        $user = User::factory()->create();

        $response = $this->get(route('users.show', $user));

        $response->assertOk()->assertViewMissing('password');
        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function test_create_form_opens_empty_without_validation_errors(): void
    {
        $response = $this->get(route('users.create'));

        $response
            ->assertOk()
            ->assertViewIs('users.create')
            ->assertDontSee('field-error')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="password"', false);
    }

    public function test_missing_user_uses_the_custom_not_found_page_and_shared_layout(): void
    {
        $response = $this->get('/users/99999');

        $response
            ->assertNotFound()
            ->assertSee('The requested user does not exist or has been deleted.')
            ->assertSee('User Management')
            ->assertSee('Back to Users');
    }
}
