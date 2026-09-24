<x-app-layout>
    <x-slot name="title">{{ __('Divisi') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Divisi') }}</h2>
        <a href="{{ route('master.divisions.create') }}" class="btn btn-primary pull-right">{{ __('Tambah Divisi') }}</a>
        <div class="clearfix"></div>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Daftar Divisi') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Keterangan') }}</th>
                        <th>{{ __('Departemen') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($divisions as $division)
                        <tr>
                            <td>{{ $division->code }}</td>
                            <td>{{ $division->name }}</td>
                            <td>{{ $division->description }}</td>
                            <td>{{ $division->departments_count }}</td>
                            <td class="text-right">
                                <a href="{{ route('master.divisions.edit', $division) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.divisions.destroy', $division) }}" class="form-inline" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus divisi ini?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">{{ __('Belum ada data divisi.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-right">
                {{ $divisions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>