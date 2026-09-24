@php
    $label = match ($status->value ?? $status) {
        App\Enums\LeaveRequestStatus::Pending->value => __('Menunggu'),
        App\Enums\LeaveRequestStatus::Approved->value => __('Disetujui'),
        App\Enums\LeaveRequestStatus::Rejected->value => __('Ditolak'),
        App\Enums\LeaveRequestStatus::Cancelled->value => __('Dibatalkan'),
        default => __('Unknown'),
    };

    $classes = match ($status->value ?? $status) {
        App\Enums\LeaveRequestStatus::Pending->value => 'label label-warning',
        App\Enums\LeaveRequestStatus::Approved->value => 'label label-success',
        App\Enums\LeaveRequestStatus::Rejected->value => 'label label-danger',
        App\Enums\LeaveRequestStatus::Cancelled->value => 'label label-default',
        default => 'label label-default',
    };
@endphp

<span class="{{ $classes }}">{{ $label }}</span>