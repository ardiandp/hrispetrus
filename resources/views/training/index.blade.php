<x-app-layout>
    <x-slot name="title">{{ __('Pelatihan') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Pelatihan') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('error') }}
        </div>
    @endif

    @forelse ($trainings as $training)
        @php
            $registration = $training->registrations->first();
        @endphp
        <div class="x_panel">
            <div class="x_title">
                <h2>{{ $training->title }}</h2>
                @if ($training->provider)
                    <span class="text-muted">{{ $training->provider }}</span>
                @endif
                @if ($registration)
                    <span class="pull-right">
                        <x-training-status-badge :status="$registration->status" />
                    </span>
                @endif
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                @if ($training->description)
                    <p class="text-muted">{{ $training->description }}</p>
                @endif

                <p class="text-muted">
                    @if ($training->start_date)
                        {{ $training->start_date->translatedFormat('d F Y') }}
                        @if ($training->end_date)
                            – {{ $training->end_date->translatedFormat('d F Y') }}
                        @endif
                    @else
                        {{ __('Tanggal belum ditentukan') }}
                    @endif
                </p>

                <div class="text-right">
                    @if ($registration)
                        @if (in_array($registration->status->value, ['registered', 'attended']))
                            <form method="POST" action="{{ route('training.unregister', [$training, $registration]) }}">
                                @csrf
                                <button type="submit" class="btn btn-default">{{ __('Batalkan Pendaftaran') }}</button>
                            </form>
                        @endif

                        @if ($registration->status->value === 'completed' && $registration->certificate_path)
                            <a href="{{ route('training.certificate.download', [$training, $registration]) }}" class="btn btn-success">{{ __('Unduh Sertifikat') }}</a>
                        @endif
                    @else
                        <form method="POST" action="{{ route('training.register', $training) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">{{ __('Daftar') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">{{ __('Belum ada pelatihan yang tersedia.') }}</div>
    @endforelse
</x-app-layout>