<x-app-layout>
    <x-slot name="title">{{ __('Payroll') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Rekap Payroll') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Rekap Payroll') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="GET" action="{{ route('payroll.admin.index') }}" class="form-inline">
                <div class="form-group">
                    <label for="month">{{ __('Periode') }}</label>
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
                        @foreach (App\Enums\PayrollStatus::cases() as $status)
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

            <hr>

            <div class="row">
                <div class="col-sm-6">
                    <p class="text-muted">{{ __('Total Periode Ini') }}</p>
                    <p class="font-bold">Rp {{ number_format($totals['net'], 0, ',', '.') }}</p>
                    <p class="text-muted small">{{ $totals['records'] }} karyawan · potongan Rp {{ number_format($totals['deduction'], 0, ',', '.') }}</p>
                </div>
                <div class="col-sm-6 text-right">
                    <form method="POST" action="{{ route('payroll.admin.generate') }}">
                        @csrf
                        <input type="hidden" name="period" value="{{ $month }}">
                        <button type="submit" onclick="return confirm('Generate/hitung ulang payroll untuk periode ini?')"
                            class="btn btn-primary">
                            {{ __('Generate Payroll') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Rekap Payroll') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-muted">{{ __('NIK') }}</th>
                        <th class="text-muted">{{ __('Nama') }}</th>
                        <th class="text-muted">{{ __('Divisi') }}</th>
                        <th class="text-right text-muted">{{ __('Gaji Pokok') }}</th>
                        <th class="text-right text-muted">{{ __('Tunjangan') }}</th>
                        <th class="text-right text-muted">{{ __('Potongan') }}</th>
                        <th class="text-right text-muted">{{ __('Bersih') }}</th>
                        <th class="text-center text-muted">{{ __('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td class="text-muted">{{ $record->employee->nik }}</td>
                            <td class="font-bold">{{ $record->employee->full_name }}</td>
                            <td class="text-muted">{{ $record->employee?->division?->name ?? '-' }}</td>
                            <td class="text-right">Rp {{ number_format((float) $record->basic_salary, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format((float) $record->total_allowance, 0, ',', '.') }}</td>
                            <td class="text-right text-danger">- Rp {{ number_format((float) $record->total_deduction, 0, ',', '.') }}</td>
                            <td class="text-right font-bold">Rp {{ number_format((float) $record->net_salary, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <x-payroll-status-badge :status="$record->status" />
                            </td>
                            <td class="text-right">
                                <a href="{{ route('payroll.admin.show', $record) }}" class="btn btn-xs btn-primary">{{ __('Slip') }}</a>
                                @if ($record->status !== App\Enums\PayrollStatus::Paid)
                                    <a href="{{ route('payroll.admin.edit', $record) }}" class="btn btn-xs btn-default">{{ __('Ubah') }}</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                {{ __('Belum ada data payroll untuk periode ini. Klik Generate Payroll.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="clearfix"></div>
            {{ $records->links() }}
        </div>
    </div>
</x-app-layout>