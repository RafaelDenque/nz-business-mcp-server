<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\ClientRepository;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GitHubAccount;
use Tests\TestCase;

class ConsentScreenTest extends TestCase
{
    use RefreshDatabase;

    protected string $url;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $key = openssl_pkey_new(['private_key_bits' => 2_048]);

        openssl_pkey_export($key, $private);

        config([
            'passport.private_key' => $private,
            'passport.public_key' => openssl_pkey_get_details($key)['key'],
        ]);

        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient(
            'Example App',
            ['https://client.example/callback'],
            confidential: false,
        );

        $this->url = '/oauth/authorize?'.http_build_query([
            'client_id' => $client->id,
            'code_challenge' => str_repeat('a', 43),
            'code_challenge_method' => 'S256',
            'redirect_uri' => 'https://client.example/callback',
            'response_type' => 'code',
            'state' => 'state',
        ]);
    }

    public function test_a_guest_signs_in_and_returns_to_the_consent_screen(): void
    {
        $this->get($this->url)->assertRedirect('/login');

        Socialite::fake('github', (new GitHubAccount)->map(['id' => 42, 'name' => null, 'nickname' => 'kiwi']));

        $this->get('/login/github/callback')->assertRedirect($this->url);
    }

    public function test_approving_returns_a_code_to_the_client(): void
    {
        $this->actingAs(User::factory()->create())->get($this->url);

        $location = $this
            ->post('/oauth/authorize', ['auth_token' => session('authToken')])
            ->assertRedirect()
            ->headers
            ->get('Location');

        $this->assertStringStartsWith('https://client.example/callback?code=', $location);
    }

    public function test_the_screen_shows_who_is_signed_in(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->get($this->url)
            ->assertOk()
            ->assertSee('Example App')
            ->assertSee($user->name)
            ->assertSee('@'.$user->username)
            ->assertSee('https://client.example/callback');
    }
}
