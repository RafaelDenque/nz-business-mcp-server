<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\PersonalAccessTokenResult;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $key = openssl_pkey_new(['private_key_bits' => 2_048]);

        openssl_pkey_export($key, $private);

        config([
            'passport.private_key' => $private,
            'passport.public_key' => openssl_pkey_get_details($key)['key'],
        ]);

        Route::middleware('auth:api')->get('/protected', function () {
            return Auth::id();
        });
    }

    public function test_a_request_without_a_token_is_rejected(): void
    {
        $this->getJson('/protected')->assertUnauthorized();
    }

    public function test_a_revoked_token_is_rejected(): void
    {
        $token = $this->token(User::factory()->create());

        $token->getToken()->revoke();

        $this
            ->withToken($token->accessToken)
            ->getJson('/protected')
            ->assertUnauthorized();
    }

    public function test_a_token_authenticates_its_user(): void
    {
        $user = User::factory()->create();

        $this
            ->withToken($this->token($user)->accessToken)
            ->getJson('/protected')
            ->assertOk()
            ->assertContent($user->id);
    }

    protected function token(User $user): PersonalAccessTokenResult
    {
        app(ClientRepository::class)->createPersonalAccessGrantClient('Tests');

        return $user->createToken('Tests');
    }
}
