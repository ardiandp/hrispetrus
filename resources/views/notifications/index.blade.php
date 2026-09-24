<x-app-layout>
    <x-slot name="title">{{ __('Notifikasi') }}</x-slot>

    <x-slot name="header">
        <h2 class="page-title">{{ __('Notifikasi') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Notifikasi') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data;
                @endphp
                <div class="media">
                    <div class="media-body">
                        <h4 class="media-heading">
                            @if (! empty($data['title']))
                                {{ $data['title'] }}
                            @elseif (($data['status'] ?? null) === 'approved')
                                ✓ {{ __('Cuti disetujui') }}
                            @elseif (($data['status'] ?? null) === 'rejected')
                                ✕ {{ __('Cuti ditolak') }}
                            @else
                                {{ __('Pengajuan cuti baru') }}
                            @endif
                            @unless ($notification->read_at)
                                <span class="label label-info">&bull;</span>
                            @endunless
                        </h4>
                        <p class="text-muted">
                            @if (! empty($data['message']))
                                {{ $data['message'] }}
                            @elseif (($data['status'] ?? null) === 'approved' || ($data['status'] ?? null) === 'rejected')
                                {{ __('Cuti') }} {{ $data['leave_type'] ?? '-' }} ({{ $data['start_date'] ?? '-' }} s/d {{ $data['end_date'] ?? '-' }})
                                @if (($data['status'] ?? null) === 'rejected' && ! empty($data['rejection_reason']))
                                    — {{ $data['rejection_reason'] }}
                                @endif
                                @if (! empty($data['decided_by']))
                                    — {{ __('oleh') }} {{ $data['decided_by'] }}
                                @endif
                            @else
                                {{ $data['employee_name'] ?? '-' }} — {{ __('Cuti') }} {{ $data['leave_type'] ?? '-' }} ({{ $data['start_date'] ?? '-' }} s/d {{ $data['end_date'] ?? '-' }})
                            @endif
                        </p>
                        <p class="text-muted"><small>{{ $notification->created_at?->diffForHumans() }}</small></p>
                        <p>
                            @if (! empty($data['url']))
                                <a href="{{ $data['url'] }}" class="btn btn-primary btn-xs">{{ __('Buka') }}</a>
                            @elseif (($data['status'] ?? null) !== 'approved' && ($data['status'] ?? null) !== 'rejected' && isset($data['leave_request_id']))
                                <a href="{{ route('approvals.leave-requests.show', $data['leave_request_id']) }}" class="btn btn-warning btn-xs">{{ __('Tinjau') }}</a>
                            @endif

                            @unless ($notification->read_at)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-default btn-xs">{{ __('Tandai dibaca') }}</button>
                                </form>
                            @endunless
                        </p>
                    </div>
                </div>
                @if (! $loop->last)
                    <hr />
                @endif
            @empty
                <p class="text-center text-muted">{{ __('Tidak ada notifikasi.') }}</p>
            @endforelse

            <div class="text-center">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>