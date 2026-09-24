<x-app-layout>
    <x-slot name="title">{{ $recruitment->job_title }}</x-slot>

    <x-slot name="header">
        <h2>{{ $recruitment->job_title }}</h2>
        <x-recruitment-status-badge :status="$recruitment->status" />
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

    <div class="row">
        <div class="col-md-8 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Informasi Lowongan') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <dl class="dl-horizontal">
                        <dt>{{ __('Jabatan Terkait') }}</dt>
                        <dd>{{ $recruitment->position?->name ?? '-' }}</dd>
                        <dt>{{ __('Departemen') }}</dt>
                        <dd>{{ $recruitment->department?->name ?? '-' }}</dd>
                        <dt>{{ __('Kebutuhan') }}</dt>
                        <dd>{{ $recruitment->quota }} {{ __('orang') }}</dd>
                        <dt>{{ __('Pengaju') }}</dt>
                        <dd>{{ $recruitment->requester?->name ?? '-' }}</dd>
                    </dl>

                    @if ($recruitment->description)
                        <h4>{{ __('Deskripsi Pekerjaan') }}</h4>
                        <p class="text-muted" style="white-space: pre-line;">{{ $recruitment->description }}</p>
                    @endif

                    @if ($recruitment->requirements)
                        <h4>{{ __('Persyaratan') }}</h4>
                        <p class="text-muted" style="white-space: pre-line;">{{ $recruitment->requirements }}</p>
                    @endif

                    @if ($recruitment->status === \App\Enums\RecruitmentStatus::Approved)
                        <div class="ln_solid"></div>
                        <form method="POST" action="{{ route('recruitment.close', $recruitment) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-default">{{ __('Tutup Rekrutmen') }}</button>
                        </form>

                        <form method="POST" action="{{ route('recruitment.destroy', $recruitment) }}" onsubmit="return confirm('{{ __('Hapus permintaan rekrutmen ini?') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">{{ __('Hapus') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Ringkasan') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <dl class="dl-horizontal">
                        <dt>{{ __('Kandidat') }}</dt>
                        <dd>{{ $recruitment->candidates->count() }} / {{ $recruitment->quota }}</dd>
                        <dt>{{ __('Diterima') }}</dt>
                        <dd class="text-success">
                            {{ $recruitment->candidates->where('status', \App\Enums\CandidateStatus::Hired)->count() }}
                        </dd>
                        <dt>{{ __('Dibuat') }}</dt>
                        <dd class="text-muted">{{ $recruitment->created_at->format('d M Y') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Tambah Kandidat') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="POST" action="{{ route('recruitment.candidates.store', $recruitment) }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="form-group">
                            <x-input-label for="name" :value="__('Nama')" />
                            <input id="name" type="text" name="name" required maxlength="191" value="{{ old('name') }}" class="form-control">
                            <x-input-error :messages="$errors->get('name')" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="form-group">
                            <x-input-label for="email" :value="__('Email')" />
                            <input id="email" type="email" name="email" maxlength="191" value="{{ old('email') }}" class="form-control">
                            <x-input-error :messages="$errors->get('email')" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="form-group">
                            <x-input-label for="phone" :value="__('Telepon')" />
                            <input id="phone" type="text" name="phone" maxlength="50" value="{{ old('phone') }}" class="form-control">
                            <x-input-error :messages="$errors->get('phone')" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="form-group">
                            <x-input-label for="resume" :value="__('Resume (PDF, maks. 2MB)')" />
                            <input id="resume" type="file" name="resume" accept="application/pdf" class="form-control">
                            <x-input-error :messages="$errors->get('resume')" />
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <x-primary-button>{{ __('Tambah') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Daftar Kandidat') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Kandidat') }}</th>
                            <th>{{ __('Kontak') }}</th>
                            <th>{{ __('Resume') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recruitment->candidates as $candidate)
                            <tr>
                                <td>{{ $candidate->name }}</td>
                                <td>
                                    @if ($candidate->email)<p>{{ $candidate->email }}</p>@endif
                                    @if ($candidate->phone)<p class="text-muted">{{ $candidate->phone }}</p>@endif
                                </td>
                                <td>
                                    @if ($candidate->resume_path)
                                        <a href="#" class="btn btn-xs btn-primary">{{ __('Unduh') }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <x-candidate-status-badge :status="$candidate->status" />
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('recruitment.candidates.update', [$recruitment, $candidate]) }}" class="form-inline">
                                        @csrf
                                        @method('PATCH')
                                        <div class="form-group">
                                            <select name="status" class="form-control">
                                                @foreach (\App\Enums\CandidateStatus::cases() as $status)
                                                    <option value="{{ $status->value }}" @selected($candidate->status === $status)>{{ $status->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-xs btn-primary">{{ __('Simpan') }}</button>
                                    </form>

                                    <form method="POST" action="{{ route('recruitment.candidates.destroy', [$recruitment, $candidate]) }}" onsubmit="return confirm('{{ __('Hapus kandidat ini?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">{{ __('Hapus') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('Belum ada kandidat.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>