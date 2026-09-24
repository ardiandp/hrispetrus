<x-app-layout>
    <x-slot name="title">{{ $activeSession->title }}</x-slot>

    <x-slot name="header">
        <h2>{{ $activeSession->title }}</h2>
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
                        @foreach ($sessions as $session)
                            <a href="{{ route('ai-chat.show', $session) }}" @class([
                                'list-group-item',
                                'active' => $session->id === $activeSession->id,
                            ])>
                                <p class="list-group-item-heading">{{ $session->title }}</p>
                                <p class="text-muted"><small>{{ $session->updated_at->diffForHumans() }}</small></p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 col-lg-9">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ $activeSession->title }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div id="chat-messages" style="max-height: 36rem; overflow-y: auto; margin-bottom: 15px;">
                        @forelse ($activeSession->messages as $message)
                            <div @class([
                                'alert',
                                'alert-info' => $message->role->value === 'user',
                                'well well-sm' => $message->role->value === 'assistant',
                            ])>
                                <p style="white-space: pre-line; margin: 0;">{{ $message->content }}</p>
                                @if ($message->token_usage > 0)
                                    <p class="text-muted"><small>{{ $message->token_usage }} token</small></p>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted">{{ __('Belum ada pesan.') }}</p>
                        @endforelse
                    </div>

                    @if ($activeSession->messages->isNotEmpty())
                        <form method="POST" action="{{ route('ai-chat.message', $activeSession) }}" style="border-top: 1px solid #ebebeb; padding-top: 15px;">
                            @csrf

                            <div class="form-group">
                                <textarea name="content" rows="2" required maxlength="2000" placeholder="{{ __('Tulis balasan Anda...') }}"
                                    class="form-control">{{ old('content') }}</textarea>
                                <x-input-error :messages="$errors->get('content')" class="mt-2" />
                            </div>

                            <div class="text-right">
                                <x-primary-button>{{ __('Kirim') }}</x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var container = document.getElementById('chat-messages');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        })();
    </script>
</x-app-layout>