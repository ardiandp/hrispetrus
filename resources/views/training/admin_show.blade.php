<x-app-layout>
    <x-slot name="title">{{ $training->title }}</x-slot>

    <x-slot name="header">
        <h2>{{ $training->title }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-sm-12">
            <a href="{{ route('training.admin.index') }}" class="btn btn-default">&larr; {{ __('Kembali') }}</a>

            <form method="POST" action="{{ route('training.admin.destroy', $training) }}" class="pull-right" onsubmit="return confirm('{{ __('Hapus pelatihan ini?') }}')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">{{ __('Hapus Pelatihan') }}</button>
            </form>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Detail Pelatihan') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <p class="text-muted">{{ $training->description ?? '-' }}</p>
            <p class="text-muted">
                {{ __('Penyelenggara') }}: {{ $training->provider ?? '-' }} ·
                {{ $training->start_date?->translatedFormat('d F Y') ?? '-' }}
                @if ($training->end_date)
                    – {{ $training->end_date->translatedFormat('d F Y') }}
                @endif
            </p>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Peserta') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Nama') }}</th>
                            <th>{{ __('Posisi / Divisi') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Sertifikat') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($training->registrations as $registration)
                            <tr>
                                <td>{{ $registration->employee?->name ?? '-' }}</td>
                                <td>
                                    {{ $registration->employee?->position?->name ?? '-' }}
                                    @if ($registration->employee?->department)
                                        <span class="text-muted">· {{ $registration->employee->department->name }}</span>
                                    @endif
                                </td>
                                <td><x-training-status-badge :status="$registration->status" /></td>
                                <td>
                                    @if ($registration->certificate_path)
                                        {{ __('Tersedia') }}
                                    @else
                                        {{ __('Belum ada') }}
                                    @endif
                                </td>
                                <td class="text-right">
                                    <details style="display:inline-block; position:relative;">
                                        <summary class="btn btn-xs btn-primary">{{ __('Kelola') }}</summary>
                                        <div style="position:absolute; right:0; top:100%; z-index:10; min-width:320px; margin-top:2px; padding:12px; background:#fff; border:1px solid #ddd; border-radius:4px; text-align:left;">
                                            <form method="POST" action="{{ route('training.admin.registrations.update', [$training, $registration]) }}" enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="form-group">
                                                    <label for="status_{{ $registration->id }}" class="control-label">{{ __('Status') }}</label>
                                                    <select id="status_{{ $registration->id }}" name="status" class="form-control">
                                                        @foreach (App\Enums\TrainingRegistrationStatus::cases() as $status)
                                                            <option value="{{ $status->value }}" @selected($registration->status === $status)>{{ $status->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="certificate_{{ $registration->id }}" class="control-label">{{ __('Sertifikat (PDF)') }}</label>
                                                    <input id="certificate_{{ $registration->id }}" name="certificate" type="file" accept="application/pdf" class="form-control">
                                                </div>
                                                <button type="submit" class="btn btn-xs btn-primary">{{ __('Simpan') }}</button>
                                            </form>

                                            <form method="POST" action="{{ route('training.admin.registrations.destroy', [$training, $registration]) }}"
                                                onsubmit="return confirm('{{ __('Hapus pendaftaran ini?') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger" style="margin-top: 8px;">{{ __('Hapus Pendaftaran') }}</button>
                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('Belum ada peserta terdaftar.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>