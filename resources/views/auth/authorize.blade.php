<x-card :title="__('Connect :client', ['client' => $client->name])">
    <div class="rounded-lg border border-neutral-200 p-4 dark:border-neutral-800">
        <p class="text-sm text-neutral-500 dark:text-neutral-400">{{ __('Signed in as') }}</p>
        <p class="font-medium">{{ $user->name }}</p>
        <p class="text-sm">{{ '@' . $user->username }}</p>
    </div>

    <div class="space-y-2 text-sm">
        <p>{{ __('This app will be able to use the server on your behalf.') }}</p>

        @if ($scopes)
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($scopes as $scope)
                    <li>{{ $scope->description }}</li>
                @endforeach
            </ul>
        @endif

        <p class="break-all text-neutral-500 dark:text-neutral-400">
            {{ __('You will be sent to :uri', ['uri' => $request->query('redirect_uri', $client->redirect_uris[0])]) }}
        </p>
    </div>

    <div class="flex gap-3">
        <form method="POST" action="{{ route('passport.authorizations.deny') }}" class="flex-1">
            @csrf
            @method('DELETE')

            <input type="hidden" name="auth_token" value="{{ $authToken }}" />

            <button class="w-full cursor-pointer rounded-lg border border-neutral-300 px-4 py-2.5 text-sm font-medium hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-800">
                {{ __('Cancel') }}
            </button>
        </form>

        <form method="POST" action="{{ route('passport.authorizations.approve') }}" class="flex-1">
            @csrf

            <input type="hidden" name="auth_token" value="{{ $authToken }}" />

            <button class="w-full cursor-pointer rounded-lg bg-neutral-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
                {{ __('Connect') }}
            </button>
        </form>
    </div>
</x-card>
