<x-app-layout>
    <x-slot name="title">{{ __('Persetujuan Rekrutmen') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Persetujuan Rekrutmen') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Daftar Permintaan') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Lowongan') }}</th>
                            <th>{{ __('Kebutuhan') }}</th>
                            <th>{{ __('Pengaju') }}</th>
                            <th>{{ __('Diajukan') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recruitments as $recruitment)
                            <tr>
                                <td>{{ $recruitment->job_title }}</td>
                                <td>
                                    {{ $recruitment->quota }} {{ __('orang') }}
                                    @if ($recruitment->position)
                                        <span class="text-muted">· {{ $recruitment->position->name }}</span>
                                    @endif
                                </td>
                                <td>{{ $recruitment->requester?->name ?? '-' }}</td>
                                <td>{{ $recruitment->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('recruitment.approval.approve', $recruitment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-xs btn-success">{{ __('Setujui') }}</button>
                                    </form>

                                    <details style="display:inline-block; position:relative;">
                                        <summary class="btn btn-xs btn-danger">{{ __('Tolak') }}</summary>
                                        <form method="POST" action="{{ route('recruitment.approval.reject', $recruitment) }}"
                                            style="position:absolute; right:0; top:100%; z-index:10; min-width:280px; margin-top:2px; padding:10px; background:#fff; border:1px solid #ddd; border-radius:4px; text-align:left;">
                                            @csrf
                                            @method('PATCH')
                                            <div class="form-group">
                                                <textarea name="rejection_reason" rows="2" required maxlength="1000" placeholder="{{ __('Alasan penolakan') }}" class="form-control"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-xs btn-danger">{{ __('Konfirmasi Tolak') }}</button>
                                        </form>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('Tidak ada permintaan rekrutmen yang menunggu persetujuan.') }}</td>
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