<x-app-layout>
    <x-slot name="title">{{ __('Absensi Saya') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Absensi Saya') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('info') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-8 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Kehadiran Hari Ini') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-muted">{{ __('Check In') }}</td>
                                <td class="font-bold">{{ $today?->clock_in ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">{{ __('Check Out') }}</td>
                                <td class="font-bold">{{ $today?->clock_out ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">{{ __('Status') }}</td>
                                <td>
                                    @if ($today)
                                        <x-attendance-status-badge :status="$today->status" />
                                    @else
                                        <span class="text-muted">{{ __('Belum check in') }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="clearfix"></div>

                    @if (! $today?->clock_in)
                        <form method="POST" action="{{ route('attendance.check-in') }}" class="form-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                {{ __('Check In') }}
                            </button>
                        </form>
                    @endif

                    @if ($today?->clock_in && ! $today?->clock_out)
                        <form method="POST" action="{{ route('attendance.check-out') }}" class="form-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                {{ __('Check Out') }}
                            </button>
                        </form>
                    @endif

                    @if ($today?->clock_in && $today?->clock_out)
                        <span class="btn btn-default disabled">
                            {{ __('Kehadiran hari ini sudah lengkap.') }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Ringkasan Bulan Ini') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-muted">{{ __('Hadir') }}</td>
                                <td class="font-bold text-success">{{ $logs->where('status', '=', 'present')->count() }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">{{ __('Terlambat') }}</td>
                                <td class="font-bold text-warning">{{ $logs->where('status', '=', 'late')->count() }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Riwayat Bulan Ini') }}</h2>
            <form method="GET" action="{{ route('attendance.index') }}" class="pull-right form-inline">
                <div class="form-group">
                    <input type="month" name="month" value="{{ $month }}" class="form-control">
                </div>
                <button type="submit" class="btn btn-default">
                    {{ __('Tampilkan') }}
                </button>
            </form>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-muted">{{ __('Tanggal') }}</th>
                        <th class="text-muted">{{ __('Check In') }}</th>
                        <th class="text-muted">{{ __('Check Out') }}</th>
                        <th class="text-muted">{{ __('Status') }}</th>
                        <th class="text-muted">{{ __('Sumber') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->date->format('d M Y') }} <span class="text-muted">{{ $log->date->format('l') }}</span></td>
                            <td>{{ $log->clock_in ?? '-' }}</td>
                            <td>{{ $log->clock_out ?? '-' }}</td>
                            <td>
                                <x-attendance-status-badge :status="$log->status" />
                            </td>
                            <td class="text-muted">{{ $log->device_source ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                {{ __('Belum ada data absensi untuk bulan ini.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>