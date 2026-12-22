<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GitHubAccount;
use Tests\TestCase;

class GitHubSignInTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_cancelled_sign_in_returns_to_the_login_page(): void
    {
        $this
            ->get('/login/github/callback?error=access_denied')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('github');

        $this->assertGuest();
    }

    public function test_a_returning_user_is_found_by_github_id(): void
    {
        $user = User::factory()->create(['github_id' => 42, 'username' => 'before']);

        Socialite::fake('github', $this->account());

        $this->get('/login/github/callback')->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $this->assertSame('kiwi', $user->refresh()->username);
    }

    public function test_an_account_without_a_name_uses_its_username(): void
    {
        Socialite::fake('github', $this->account(['name' => null]));

        $this->get('/login/github/callback');

        $this->assertDatabaseHas('users', ['name' => 'kiwi']);
    }

    public function test_an_expired_sign_in_returns_to_the_login_page(): void
    {
        Socialite::fake('github', fn () => throw new InvalidStateException);

        $this
            ->get('/login/github/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('github');

        $this->assertGuest();
    }

    public function test_the_first_sign_in_creates_the_user(): void
    {
        Socialite::fake('github', $this->account());

        $this->get('/login/github/callback')->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['github_id' => 42, 'name' => 'Kiri Example', 'username' => 'kiwi']);
    }

    public function test_the_redirect_goes_to_github_without_asking_for_scopes(): void
    {
        config(['services.github.client_id' => 'client', 'services.github.client_secret' => 'secret']);

        $location = $this->get('/login/github')->assertRedirect()->headers->get('Location');

        parse_str(parse_url($location, PHP_URL_QUERY), $query);

        $this->assertStringStartsWith('https://github.com/login/oauth/authorize?', $location);
        $this->assertSame('client', $query['client_id']);
        $this->assertSame(url('/login/github/callback'), $query['redirect_uri']);
        $this->assertSame('', $query['scope']);
        $this->assertNotEmpty($query['state']);
    }

    protected function account(array $attributes = []): GitHubAccount
    {
        return (new GitHubAccount)->map([
            'id' => 42,
            'name' => 'Kiri Example',
            'nickname' => 'kiwi',
            ...$attributes,
        ]);
    }
}
