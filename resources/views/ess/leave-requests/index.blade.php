<x-app-layout>
    <x-slot name="title">{{ __('Pengajuan Cuti') }}</x-slot>

    <x-slot name="header">
        <div class="clearfix">
            <h2 class="pull-left">{{ __('Pengajuan Cuti') }}</h2>
            <a href="{{ route('ess.leave-requests.create') }}" class="btn btn-primary pull-right">
                {{ __('Ajukan Cuti') }}
            </a>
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
            <h2>{{ __('Pengajuan Cuti') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Jenis Cuti') }}</th>
                        <th>{{ __('Tanggal') }}</th>
                        <th>{{ __('Durasi') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaveRequests as $leaveRequest)
                        <tr>
                            <td>{{ $leaveRequest->leaveType?->name }}</td>
                            <td>
                                {{ $leaveRequest->start_date?->format('d M Y') }} — {{ $leaveRequest->end_date?->format('d M Y') }}
                            </td>
                            <td>{{ rtrim(rtrim($leaveRequest->duration_days, '0'), '.') }} {{ __('hari') }}</td>
                            <td>
                                <x-leave-status-badge :status="$leaveRequest->status" />
                            </td>
                            <td>
                                <a href="{{ route('ess.leave-requests.show', $leaveRequest) }}" class="btn btn-xs btn-primary">{{ __('Detail') }}</a>

                                @if ($leaveRequest->status === \App\Enums\LeaveRequestStatus::Pending)
                                    <form method="POST" action="{{ route('ess.leave-requests.cancel', $leaveRequest) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" onclick="return confirm('{{ __('Yakin ingin membatalkan pengajuan ini?') }}')" class="btn btn-xs btn-danger">
                                            {{ __('Batalkan') }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">{{ __('Belum ada pengajuan cuti.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-center">
                {{ $leaveRequests->links() }}
            </div>
        </div>
    </div>
</x-app-layout>