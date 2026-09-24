<x-app-layout>
    <x-slot name="title">{{ __('Dashboard') }}</x-slot>

    <x-slot name="header">
        <h2 class="page-title">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Selamat datang, :name!', ['name' => auth()->user()->name]) }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <p class="text-muted">
                {{ auth()->user()->role?->name }} — {{ auth()->user()->employee?->position?->name ?? auth()->user()->email }}
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="x_panel">
                <div class="x_content">
                    <i class="fa fa-users"></i>
                    <h3>{{ $totalEmployees }}</h3>
                    <p class="text-muted">{{ __('Total Karyawan') }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="x_panel">
                <div class="x_content">
                    <i class="fa fa-calendar-check-o"></i>
                    <h3>{{ $pendingApprovals }}</h3>
                    <p class="text-muted">{{ __('Pengajuan Cuti Menunggu Persetujuan') }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="x_panel">
                <div class="x_content">
                    <i class="fa fa-clock-o"></i>
                    <h3>{{ $todayAttendance }}</h3>
                    <p class="text-muted">{{ __('Kehadiran Hari Ini') }}</p>
                </div>
            </div>
        </div>
    </div>

    @if ($recentPendingRequests->isNotEmpty())
        <div class="x_panel">
            <div class="x_title">
                <h2>{{ __('Pengajuan Cuti Terbaru') }}</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Karyawan') }}</th>
                            <th>{{ __('Tipe Cuti') }}</th>
                            <th>{{ __('Tanggal') }}</th>
                            <th class="text-right">{{ __('Hari') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentPendingRequests as $request)
                            <tr>
                                <td>{{ $request->employee?->full_name }}</td>
                                <td>{{ $request->leaveType?->name }}</td>
                                <td>{{ $request->start_date->format('d M Y') }} – {{ $request->end_date->format('d M Y') }}</td>
                                <td class="text-right">{{ $request->duration_days }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app-layout>