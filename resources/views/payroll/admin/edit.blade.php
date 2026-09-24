<x-app-layout>
    <x-slot name="title">{{ __('Ubah Payroll') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Ubah Payroll') }}</h2>
        <a href="{{ route('payroll.admin.index', ['month' => sprintf('%04d-%02d', $payroll->period_year, $payroll->period_month)]) }}" class="btn btn-default btn-sm">← {{ __('Kembali') }}</a>
    </x-slot>

    <div class="row">
        <div class="col-md-8 col-md-offset-2 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Ubah Payroll') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="text-muted">{{ __('Karyawan') }}: <span class="font-bold">{{ $payroll->employee?->full_name }}</span></p>
                    <p class="text-muted">{{ __('Periode') }}: <span class="font-bold">{{ $payroll->period_month }} / {{ $payroll->period_year }}</span></p>

                    <form method="POST" action="{{ route('payroll.admin.update', $payroll) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="basic_salary" class="control-label">{{ __('Gaji Pokok') }}</label>
                            <input id="basic_salary" name="basic_salary" type="number" step="0.01" min="0" required
                                value="{{ old('basic_salary', $payroll->basic_salary) }}"
                                class="form-control">
                            @error('basic_salary')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="total_allowance" class="control-label">{{ __('Total Tunjangan') }}</label>
                            <input id="total_allowance" name="total_allowance" type="number" step="0.01" min="0" required
                                value="{{ old('total_allowance', $payroll->total_allowance) }}"
                                class="form-control">
                            @error('total_allowance')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="total_deduction" class="control-label">{{ __('Total Potongan') }}</label>
                            <input id="total_deduction" name="total_deduction" type="number" step="0.01" min="0" required
                                value="{{ old('total_deduction', $payroll->total_deduction) }}"
                                class="form-control">
                            @error('total_deduction')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="control-label">{{ __('Status') }}</label>
                            <select id="status" name="status" class="form-control">
                                @foreach (App\Enums\PayrollStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $payroll->status->value) === $status->value)>{{ $status->name }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="clearfix">
                            <a href="{{ route('payroll.admin.index', ['month' => sprintf('%04d-%02d', $payroll->period_year, $payroll->period_month)]) }}" class="btn btn-default">
                                {{ __('Batal') }}
                            </a>
                            <button type="submit" class="btn btn-primary pull-right">
                                {{ __('Simpan') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>