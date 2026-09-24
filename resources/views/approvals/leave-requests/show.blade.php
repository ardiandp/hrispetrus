<x-app-layout>
    <x-slot name="title">{{ __('Tinjau Pengajuan Cuti') }}</x-slot>

    <x-slot name="header">
        <div class="clearfix">
            <h2 class="pull-left">{{ __('Tinjau Pengajuan Cuti') }}</h2>
            <a href="{{ route('approvals.leave-requests.index') }}" class="btn btn-default pull-right">{{ __('Kembali') }}</a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            <ul class="list-unstyled text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ $leaveRequest->employee->full_name }} <x-leave-status-badge :status="$leaveRequest->status" /></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <dl class="dl-horizontal">
                <dt>{{ __('NIK') }}</dt>
                <dd>{{ $leaveRequest->employee->nik }}</dd>

                <dt>{{ __('Jabatan') }}</dt>
                <dd>{{ $leaveRequest->employee->position?->name }}</dd>

                <dt>{{ __('Jenis Cuti') }}</dt>
                <dd>{{ $leaveRequest->leaveType?->name }}</dd>

                <dt>{{ __('Periode') }}</dt>
                <dd>
                    {{ $leaveRequest->start_date?->format('d M Y') }} s/d {{ $leaveRequest->end_date?->format('d M Y') }}
                </dd>

                <dt>{{ __('Durasi (hari kerja)') }}</dt>
                <dd>{{ rtrim(rtrim($leaveRequest->duration_days, '0'), '.') }}</dd>

                <dt>{{ __('Alasan') }}</dt>
                <dd>{{ $leaveRequest->reason }}</dd>
            </dl>
        </div>
    </div>

    @if ($leaveRequest->status === \App\Enums\LeaveRequestStatus::Pending)
        <div class="row">
            <div class="col-md-6">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>{{ __('Setujui') }}</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <form method="POST" action="{{ route('approvals.leave-requests.approve', $leaveRequest) }}">
                            @csrf
                            @method('PATCH')
                            <p class="text-muted">{{ __('Setujui pengajuan cuti karyawan ini.') }}</p>
                            <button type="submit" class="btn btn-success btn-block">{{ __('Setujui') }}</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>{{ __('Tolak') }}</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <form method="POST" action="{{ route('approvals.leave-requests.reject', $leaveRequest) }}">
                            @csrf
                            @method('PATCH')
                            <div class="form-group">
                                <label for="rejection_reason" class="control-label">{{ __('Alasan Penolakan') }}</label>
                                <textarea id="rejection_reason" name="rejection_reason" rows="3" required maxlength="500" class="form-control">{{ old('rejection_reason') }}</textarea>
                                @error('rejection_reason')
                                    <span class="help-block text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-danger btn-block">{{ __('Tolak') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>