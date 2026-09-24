<x-app-layout>
    <x-slot name="title">{{ __('Detail Pengajuan Cuti') }}</x-slot>

    <x-slot name="header">
        <div class="clearfix">
            <h2 class="pull-left">{{ __('Detail Pengajuan Cuti') }}</h2>
            <a href="{{ route('ess.leave-requests.index') }}" class="btn btn-default pull-right">{{ __('Kembali') }}</a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ $leaveRequest->leaveType?->name }} <x-leave-status-badge :status="$leaveRequest->status" /></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <dl class="dl-horizontal">
                <dt>{{ __('Pemohon') }}</dt>
                <dd>{{ $leaveRequest->employee->full_name }}</dd>

                <dt>{{ __('Periode') }}</dt>
                <dd>
                    {{ $leaveRequest->start_date?->format('d M Y') }} s/d {{ $leaveRequest->end_date?->format('d M Y') }}
                </dd>

                <dt>{{ __('Durasi (hari kerja)') }}</dt>
                <dd>{{ rtrim(rtrim($leaveRequest->duration_days, '0'), '.') }}</dd>

                <dt>{{ __('Alasan') }}</dt>
                <dd>{{ $leaveRequest->reason }}</dd>

                <dt>{{ __('Diajukan') }}</dt>
                <dd>{{ $leaveRequest->created_at?->format('d M Y H:i') }}</dd>

                @if (in_array($leaveRequest->status, [\App\Enums\LeaveRequestStatus::Approved, \App\Enums\LeaveRequestStatus::Rejected], true))
                    <dt>{{ __('Penyetuju') }}</dt>
                    <dd>{{ $leaveRequest->approver?->name }}</dd>

                    <dt>{{ __('Waktu Keputusan') }}</dt>
                    <dd>{{ $leaveRequest->approved_at?->format('d M Y H:i') }}</dd>

                    @if ($leaveRequest->rejection_reason)
                        <dt>{{ __('Alasan Penolakan') }}</dt>
                        <dd>{{ $leaveRequest->rejection_reason }}</dd>
                    @endif
                @endif
            </dl>
        </div>
    </div>

    @if ($leaveRequest->status === \App\Enums\LeaveRequestStatus::Pending)
        <div class="text-right">
            <form method="POST" action="{{ route('ess.leave-requests.cancel', $leaveRequest) }}" style="display: inline;">
                @csrf
                <button type="submit" onclick="return confirm('{{ __('Yakin ingin membatalkan pengajuan ini?') }}')" class="btn btn-danger">
                    {{ __('Batalkan Pengajuan') }}
                </button>
            </form>
        </div>
    @endif
</x-app-layout>