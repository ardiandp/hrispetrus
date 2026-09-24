<x-app-layout>
    <x-slot name="title">{{ $employee->full_name }}</x-slot>

    <x-slot name="header">
        <h2 class="pull-left">{{ $employee->full_name }}</h2>
        <div class="pull-right">
            <a href="{{ route('master.employees.edit', $employee) }}" class="btn btn-primary">
                {{ __('Ubah') }}
            </a>
            <a href="{{ route('master.employees.index') }}" class="btn btn-default">{{ __('Kembali') }}</a>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-md-4 col-sm-12">
            <div class="x_panel">
                <div class="x_content text-center">
                    @if ($employee->photo_path)
                        <img src="{{ asset('storage/'.$employee->photo_path) }}" alt="{{ $employee->full_name }}" class="img-circle" style="width:128px;height:128px;object-fit:cover;">
                    @else
                        <div class="center-block" style="width:128px;height:128px;border-radius:50%;background-color:#eef2f7;line-height:128px;font-size:36px;font-weight:600;color:#5b8def;">
                            {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                        </div>
                    @endif

                    <h3>{{ $employee->full_name }}</h3>
                    <p class="text-muted">{{ $employee->position?->name ?? __('Belum ada jabatan') }}</p>
                    <p class="text-muted">{{ $employee->nik }}</p>

                    <div>
                        @if ($employee->is_active)
                            <span class="label label-success">{{ __('Aktif') }}</span>
                        @else
                            <span class="label label-danger">{{ __('Nonaktif') }}</span>
                        @endif

                        @if ($employee->user)
                            <span class="label label-primary">{{ __('Punya Akun Login') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Data Pribadi') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <dl class="dl-horizontal">
                        <dt>{{ __('Jenis Kelamin') }}</dt>
                        <dd>{{ $employee->gender ?? '-' }}</dd>
                        <dt>{{ __('Tanggal Lahir') }}</dt>
                        <dd>{{ $employee->birth_date?->format('d M Y') ?? '-' }}</dd>
                        <dt>{{ __('No. HP') }}</dt>
                        <dd>{{ $employee->mobile_phone ?? '-' }}</dd>
                        <dt>{{ __('Email') }}</dt>
                        <dd>{{ $employee->user?->email ?? '-' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Data Organisasi') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <dl class="dl-horizontal">
                        <dt>{{ __('Divisi') }}</dt>
                        <dd>{{ $employee->division?->name ?? '-' }}</dd>
                        <dt>{{ __('Departemen') }}</dt>
                        <dd>{{ $employee->department?->name ?? '-' }}</dd>
                        <dt>{{ __('Sub-Departemen') }}</dt>
                        <dd>{{ $employee->subDepartment?->name ?? '-' }}</dd>
                        <dt>{{ __('Atasan Langsung') }}</dt>
                        <dd>{{ $employee->manager?->full_name ?? '-' }}</dd>
                        <dt>{{ __('Shift') }}</dt>
                        <dd>{{ $employee->shift?->name ?? '-' }}</dd>
                        <dt>{{ __('Tanggal Bergabung') }}</dt>
                        <dd>{{ $employee->join_date?->format('d M Y') ?? '-' }}</dd>
                        @if ($employee->resignation_date)
                            <dt>{{ __('Tanggal Keluar') }}</dt>
                            <dd>{{ $employee->resignation_date->format('d M Y') }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Sertifikat Pelatihan') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    @php
                        $certificates = $employee->trainingRegistrations()
                            ->whereHas('training')
                            ->whereNotNull('certificate_path')
                            ->with('training')
                            ->latest()
                            ->get();
                    @endphp

                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>{{ __('Pelatihan') }}</th>
                                <th>{{ __('Penyelenggara') }}</th>
                                <th class="text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($certificates as $certificate)
                                <tr>
                                    <td>{{ $certificate->training->title }}</td>
                                    <td>{{ $certificate->training->provider ?? '-' }}</td>
                                    <td class="text-right">
                                        <a href="{{ route('training.certificate.download', [$certificate->training, $certificate]) }}"
                                            class="btn btn-xs btn-primary">
                                            {{ __('Unduh') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">{{ __('Belum ada sertifikat.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>