<x-app-layout>
    <x-slot name="title">{{ __('Asisten AI') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Asisten AI') }}</h2>
    </x-slot>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 col-lg-3">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Riwayat Percakapan') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="list-group" style="max-height: 28rem; overflow-y: auto;">
                        @forelse ($sessions as $session)
                            <a href="{{ route('ai-chat.show', $session) }}" class="list-group-item">
                                <p class="list-group-item-heading">{{ $session->title }}</p>
                                <p class="text-muted"><small>{{ $session->messages_count }} pesan &middot; {{ $session->updated_at->diffForHumans() }}</small></p>
                            </a>
                        @empty
                            <p class="text-muted">{{ __('Belum ada percakapan.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 col-lg-9">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Mulai Percakapan Baru') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="text-muted">
                        {{ __("Tanyakan seputar kebijakan perusahaan, SOP, atau prosedur HR. Batas :limit pesan per jam per pengguna.", ['limit' => config('services.ollama.rate_limit_per_hour', 20)]) }}
                    </p>

                    <form method="POST" action="{{ route('ai-chat.store') }}">
                        @csrf

                        <div class="form-group">
                            <textarea name="content" rows="5" required maxlength="2000" placeholder="{{ __('Tulis pertanyaan Anda...') }}"
                                class="form-control">{{ old('content') }}</textarea>
                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>

                        <div class="text-right">
                            <x-primary-button>{{ __('Kirim') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>