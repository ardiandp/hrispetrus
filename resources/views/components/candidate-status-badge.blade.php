@props(['status'])

@php
    $config = [
        'applied' => ['label label-default', 'Melamar'],
        'screening' => ['label label-info', 'Seleksi'],
        'interview' => ['label label-primary', 'Interview'],
        'offer' => ['label label-warning', 'Penawaran'],
        'hired' => ['label label-success', 'Diterima'],
        'rejected' => ['label label-danger', 'Ditolak'],
    ];
    $style = $config[$status->value] ?? ['label label-default', $status->value];
@endphp

<span class="{{ $style[0] }}">{{ $style[1] }}</span>