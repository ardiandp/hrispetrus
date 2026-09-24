<x-app-layout>
    <x-slot name="title">{{ __('Slip Gaji') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Slip Gaji') }}</h2>
        @if (auth()->user()->hasRole(['super-admin', 'hr']))
            <a href="{{ route('payroll.admin.index', ['month' => sprintf('%04d-%02d', $payroll->period_year, $payroll->period_month)]) }}" class="btn btn-default btn-sm">
                {{ __('Rekap Payroll') }} →
            </a>
        @endif
    </x-slot>

    <div class="row">
        <div class="col-md-8 col-md-offset-2 col-sm-12">
            @include('payroll.partials.slip', ['payroll' => $payroll])
        </div>
    </div>
</x-app-layout>