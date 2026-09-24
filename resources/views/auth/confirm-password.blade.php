<x-guest-layout>
    <p class="text-muted">
        {{ __('Ini adalah area aman pada aplikasi. Harap konfirmasi kata sandi Anda sebelum melanjutkan.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="clearfix"></div>

        <div class="text-left">
            <x-primary-button>
                {{ __('Konfirmasi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>