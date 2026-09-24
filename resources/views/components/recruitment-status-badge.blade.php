@props(['status'])

@php
    $config = [
        'pending' => ['label label-warning', 'Menunggu'],
        'approved' => ['label label-success', 'Disetujui'],
        'rejected' => ['label label-danger', 'Ditolak'],
        'closed' => ['label label-default', 'Ditutup'],
    ];
    $style = $config[$status->value] ?? ['label label-default', $status->value];
@endphp

<span class="{{ $style[0] }}">{{ $style[1] }}</span>