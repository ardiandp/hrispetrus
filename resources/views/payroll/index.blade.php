<x-app-layout>
    <x-slot name="title">{{ __('Slip Gaji Saya') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Slip Gaji Saya') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Slip Gaji Saya') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-muted">{{ __('Periode') }}</th>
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
                            <td>{{ $record->period_month }} / {{ $record->period_year }}</td>
                            <td class="text-right">Rp {{ number_format((float) $record->basic_salary, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format((float) $record->total_allowance, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format((float) $record->total_deduction, 0, ',', '.') }}</td>
                            <td class="text-right font-bold">Rp {{ number_format((float) $record->net_salary, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <x-payroll-status-badge :status="$record->status" />
                            </td>
                            <td class="text-right">
                                @if ($record->status !== App\Enums\PayrollStatus::Pending)
                                    <a href="{{ route('payroll.show', $record) }}" class="btn btn-xs btn-primary">{{ __('Lihat Slip') }}</a>
                                @else
                                    <span class="text-muted">{{ __('Belum rilis') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                {{ __('Belum ada slip gaji.') }}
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