<x-app-layout>
    <x-slot name="title">{{ __('Jabatan') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Jabatan') }}</h2>
        <a href="{{ route('master.positions.create') }}" class="btn btn-primary">{{ __('Tambah Jabatan') }}</a>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Data Jabatan') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Keterangan') }}</th>
                        <th>{{ __('Karyawan') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($positions as $position)
                        <tr>
                            <td>{{ $position->code }}</td>
                            <td>{{ $position->name }}</td>
                            <td>{{ $position->description }}</td>
                            <td>{{ $position->employees_count }}</td>
                            <td class="text-right">
                                <a href="{{ route('master.positions.edit', $position) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.positions.destroy', $position) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus jabatan ini?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                {{ __('Belum ada data jabatan.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $positions->links() }}
        </div>
    </div>
</x-app-layout>