<div class="x_panel">
    <div class="x_title">
        <h2>{{ __('Slip Gaji') }}</h2>
        <div class="clearfix"></div>
    </div>
    <div class="x_content">
        <div class="row">
            <div class="col-sm-6">
                <p class="font-bold">{{ $payroll->employee?->full_name }} · {{ $payroll->employee?->nik }}</p>
            </div>
            <div class="col-sm-6 text-right">
                <p class="font-bold">{{ __('Periode') }}</p>
                <p class="text-muted">{{ $payroll->period_month }} / {{ $payroll->period_year }}</p>
            </div>
        </div>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th class="text-muted">{{ __('Divisi') }}</th>
                    <td>{{ $payroll->employee?->division?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted">{{ __('Jabatan') }}</th>
                    <td>{{ $payroll->employee?->position?->name ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td class="text-muted">{{ __('Gaji Pokok') }}</td>
                    <td class="text-right">Rp {{ number_format((float) $payroll->basic_salary, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">{{ __('Total Tunjangan') }}</td>
                    <td class="text-right text-success">+ Rp {{ number_format((float) $payroll->total_allowance, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">{{ __('Total Potongan') }}</td>
                    <td class="text-right text-danger">- Rp {{ number_format((float) $payroll->total_deduction, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="well well-sm clearfix">
            <span class="pull-left font-bold">{{ __('Gaji Bersih (Take Home Pay)') }}</span>
            <span class="pull-right font-bold">Rp {{ number_format((float) $payroll->net_salary, 0, ',', '.') }}</span>
        </div>

        <div class="hidden-print clearfix">
            <div class="pull-left">
                <x-payroll-status-badge :status="$payroll->status" />
            </div>
            <div class="pull-right">
                <button type="button" onclick="window.print()" class="btn btn-primary">
                    {{ __('Cetak Slip') }}
                </button>
            </div>
        </div>
    </div>
</div>