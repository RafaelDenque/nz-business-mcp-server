<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Laravel\Socialite\Contracts\User as GitHubAccount;

#[Fillable(['github_id', 'name', 'username'])]
class User extends Authenticatable implements OAuthenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasUlids, Notifiable;

    public static function fromGitHub(GitHubAccount $account): static
    {
        return static::updateOrCreate(['github_id' => $account->getId()], [
            'name' => $account->getName() ?: $account->getNickname(),
            'username' => $account->getNickname(),
        ]);
    }
}
