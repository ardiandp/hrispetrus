@php
    $label = match ($status->value ?? $status) {
        App\Enums\PayrollStatus::Pending->value => __('Menunggu'),
        App\Enums\PayrollStatus::Processed->value => __('Diproses'),
        App\Enums\PayrollStatus::Paid->value => __('Dibayar'),
        default => __('Unknown'),
    };

    $classes = match ($status->value ?? $status) {
        App\Enums\PayrollStatus::Pending->value => 'label label-default',
        App\Enums\PayrollStatus::Processed->value => 'label label-warning',
        App\Enums\PayrollStatus::Paid->value => 'label label-success',
        default => 'label label-default',
    };
@endphp

<span class="{{ $classes }}">{{ $label }}</span>