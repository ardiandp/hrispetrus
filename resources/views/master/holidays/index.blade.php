<x-app-layout>
    <x-slot name="title">{{ __('Jadwal Libur') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Jadwal Libur') }}</h2>
        <a href="{{ route('master.holidays.create') }}" class="btn btn-primary">{{ __('Tambah Libur') }}</a>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Data Libur') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Tanggal') }}</th>
                        <th>{{ __('Nama Libur') }}</th>
                        <th>{{ __('Berulang Tahunan') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($holidays as $holiday)
                        <tr>
                            <td>{{ $holiday->date->format('d M Y') }}</td>
                            <td>{{ $holiday->name }}</td>
                            <td>
                                {{ $holiday->is_recurring ? __('Ya') : __('Tidak') }}
                            </td>
                            <td class="text-right">
                                <a href="{{ route('master.holidays.edit', $holiday) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.holidays.destroy', $holiday) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus libur ini?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                {{ __('Belum ada data libur.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $holidays->links() }}
        </div>
    </div>
</x-app-layout>