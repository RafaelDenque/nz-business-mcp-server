<x-card :title="__('Sign In')">
    @error('github')
        <p role="alert" class="rounded-lg bg-red-50 p-3 text-center text-sm text-red-700 dark:bg-red-950 dark:text-red-200">{{ $message }}</p>
    @enderror

    <a href="{{ route('login.github') }}" class="block rounded-lg bg-neutral-900 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
        {{ __('Continue With GitHub') }}
    </a>
</x-card>
