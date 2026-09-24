<x-app-layout>
    <x-slot name="title">{{ __('Rekap Absensi') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Rekap Absensi') }}</h2>
        <a href="{{ route('attendance.admin.import') }}" class="btn btn-primary btn-sm">
            {{ __('Import Data') }}
        </a>
    </x-slot>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Rekap Absensi') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="GET" action="{{ route('attendance.admin.index') }}" class="form-inline">
                <div class="form-group">
                    <label for="month">{{ __('Bulan') }}</label>
                    <input id="month" type="month" name="month" value="{{ $month }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="division_id">{{ __('Divisi') }}</label>
                    <select id="division_id" name="division_id" class="form-control">
                        <option value="">{{ __('Semua Divisi') }}</option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}" @selected(request('division_id') == $division->id)>{{ $division->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">{{ __('Status') }}</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">{{ __('Semua Status') }}</option>
                        @foreach (App\Enums\AttendanceStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') == $status->value)>{{ $status->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="q">{{ __('Cari') }}</label>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Nama / NIK') }}" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">
                    {{ __('Terapkan') }}
                </button>
            </form>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Rekap Absensi') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-muted">{{ __('NIK') }}</th>
                        <th class="text-muted">{{ __('Nama') }}</th>
                        <th class="text-muted">{{ __('Divisi') }}</th>
                        <th class="text-muted">{{ __('Tanggal') }}</th>
                        <th class="text-muted">{{ __('Check In') }}</th>
                        <th class="text-muted">{{ __('Check Out') }}</th>
                        <th class="text-muted">{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-muted">{{ $log->employee->nik }}</td>
                            <td class="font-bold">{{ $log->employee->full_name }}</td>
                            <td class="text-muted">{{ $log->employee->division?->name }}</td>
                            <td>{{ $log->date->format('d M Y') }}</td>
                            <td>{{ $log->clock_in ?? '-' }}</td>
                            <td>{{ $log->clock_out ?? '-' }}</td>
                            <td>
                                <x-attendance-status-badge :status="$log->status" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                {{ __('Tidak ada data absensi.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="clearfix"></div>
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>