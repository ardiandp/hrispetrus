<x-guest-layout>
    <p class="text-muted">
        {{ __('Terima kasih telah mendaftar! Sebelum memulai, bisakah Anda memverifikasi alamat email dengan mengklik tautan yang baru saja kami kirimkan? Jika Anda tidak menerima email, dengan senang hati kami kirimkan lagi.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-info">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.') }}
        </div>
    @endif

    <div class="clearfix"></div>

    <div class="text-left">
        <form method="POST" action="{{ route('verification.send') }}" style="display: inline-block;">
            @csrf
            <x-primary-button>
                {{ __('Kirim Ulang Email Verifikasi') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="display: inline-block;">
            @csrf
            <x-secondary-button>
                {{ __('Keluar') }}
            </x-secondary-button>
        </form>
    </div>
</x-guest-layout>