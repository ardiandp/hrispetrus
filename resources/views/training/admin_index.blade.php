<x-app-layout>
    <x-slot name="title">{{ __('Kelola Pelatihan') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Kelola Pelatihan') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Daftar Pelatihan') }}</h2>
            <a href="{{ route('training.admin.create') }}" class="btn btn-primary pull-right">{{ __('Buat Pelatihan') }}</a>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <p class="text-muted">{{ __('Kelola program pelatihan dan pendaftaran karyawan.') }}</p>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Judul') }}</th>
                            <th>{{ __('Penyelenggara') }}</th>
                            <th>{{ __('Tanggal') }}</th>
                            <th>{{ __('Peserta') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trainings as $training)
                            <tr>
                                <td>{{ $training->title }}</td>
                                <td>{{ $training->provider ?? '-' }}</td>
                                <td>
                                    @if ($training->start_date)
                                        {{ $training->start_date->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $training->registrations_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('training.admin.show', $training) }}" class="btn btn-xs btn-primary">{{ __('Detail') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('Belum ada pelatihan.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>