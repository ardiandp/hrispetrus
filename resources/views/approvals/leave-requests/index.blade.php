<x-app-layout>
    <x-slot name="title">{{ __('Persetujuan Cuti') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Persetujuan Cuti') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Persetujuan Cuti') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Pemohon') }}</th>
                        <th>{{ __('Jenis Cuti') }}</th>
                        <th>{{ __('Periode') }}</th>
                        <th>{{ __('Durasi') }}</th>
                        <th>{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaveRequests as $leaveRequest)
                        <tr>
                            <td>{{ $leaveRequest->employee->full_name }}</td>
                            <td>{{ $leaveRequest->leaveType?->name }}</td>
                            <td>
                                {{ $leaveRequest->start_date?->format('d M Y') }} — {{ $leaveRequest->end_date?->format('d M Y') }}
                            </td>
                            <td>{{ rtrim(rtrim($leaveRequest->duration_days, '0'), '.') }} {{ __('hari') }}</td>
                            <td>
                                <a href="{{ route('approvals.leave-requests.show', $leaveRequest) }}" class="btn btn-xs btn-primary">{{ __('Tinjau') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">{{ __('Tidak ada pengajuan yang menunggu persetujuan.') }}</td>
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