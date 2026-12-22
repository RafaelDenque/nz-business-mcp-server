<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GithubProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class GitHubController extends Controller
{
    public function callback(Request $request): RedirectResponse
    {
        if ($request->has('error')) {
            return $this->reject(__('GitHub sign-in was cancelled.'));
        }

        try {
            $account = $this->provider()->user();
        } catch (InvalidStateException) {
            return $this->reject(__('Your sign-in expired. Please try again.'));
        }

        Auth::login(User::fromGitHub($account));

        return redirect()->intended();
    }

    public function redirect(): SymfonyRedirectResponse
    {
        return $this
            ->provider()
            ->redirect();
    }

    /** @return GithubProvider */
    protected function provider(): mixed
    {
        return Socialite::driver('github')->setScopes([]);
    }

    protected function reject(string $message): RedirectResponse
    {
        return to_route('login')->withErrors(['github' => $message]);
    }
}
