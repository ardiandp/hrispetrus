@php
    $label = match ($status->value ?? $status) {
        App\Enums\AttendanceStatus::Present->value => __('Hadir'),
        App\Enums\AttendanceStatus::Late->value => __('Terlambat'),
        App\Enums\AttendanceStatus::Absent->value => __('Absen'),
        default => __('Unknown'),
    };

    $classes = match ($status->value ?? $status) {
        App\Enums\AttendanceStatus::Present->value => 'label label-success',
        App\Enums\AttendanceStatus::Late->value => 'label label-warning',
        App\Enums\AttendanceStatus::Absent->value => 'label label-default',
        default => 'label label-default',
    };
@endphp

<span class="{{ $classes }}">{{ $label }}</span>