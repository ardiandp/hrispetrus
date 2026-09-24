<x-app-layout>
    <x-slot name="title">{{ __('Rekrutmen') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Rekrutmen') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Daftar Permintaan Rekrutmen') }}</h2>
            <a href="{{ route('recruitment.create') }}" class="btn btn-primary pull-right">{{ __('Buat Permintaan') }}</a>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="GET" action="{{ route('recruitment.index') }}" class="form-inline">
                <div class="form-group">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Cari jabatan...') }}" class="form-control">
                </div>
                <div class="form-group">
                    <select name="status" class="form-control">
                        <option value="">{{ __('Semua status') }}</option>
                        @foreach (App\Enums\RecruitmentStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-default">{{ __('Filter') }}</button>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Jabatan') }}</th>
                            <th>{{ __('Kebutuhan') }}</th>
                            <th>{{ __('Kandidat') }}</th>
                            <th>{{ __('Pengaju') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recruitments as $recruitment)
                            <tr>
                                <td>{{ $recruitment->job_title }}</td>
                                <td>
                                    {{ $recruitment->position?->name ?? '-' }}
                                    @if ($recruitment->department)
                                        <span class="text-muted">· {{ $recruitment->department->name }}</span>
                                    @endif
                                </td>
                                <td>{{ $recruitment->candidates_count }} / {{ $recruitment->quota }}</td>
                                <td>{{ $recruitment->requester?->name ?? '-' }}</td>
                                <td>
                                    <x-recruitment-status-badge :status="$recruitment->status" />
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('recruitment.show', $recruitment) }}" class="btn btn-xs btn-primary">{{ __('Detail') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ __('Belum ada permintaan rekrutmen.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-right">
                {{ $recruitments->links() }}
            </div>
        </div>
    </div>
</x-app-layout>