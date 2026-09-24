@props(['status'])

@php
    $config = [
        'registered' => ['label label-info', 'Terdaftar'],
        'attended' => ['label label-warning', 'Hadir'],
        'completed' => ['label label-success', 'Selesai'],
        'cancelled' => ['label label-default', 'Dibatalkan'],
    ];
    $style = $config[$status->value] ?? ['label label-default', $status->value];
@endphp

<span class="{{ $style[0] }}">{{ $style[1] }}</span>