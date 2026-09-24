<x-app-layout>
    <x-slot name="title">{{ __('Sub-Departemen') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Sub-Departemen') }}</h2>
        <a href="{{ route('master.sub-departments.create') }}" class="btn btn-primary pull-right">{{ __('Tambah Sub-Departemen') }}</a>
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
            <h2>{{ __('Daftar Sub-Departemen') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Departemen') }}</th>
                        <th>{{ __('Karyawan') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subDepartments as $subDepartment)
                        <tr>
                            <td>{{ $subDepartment->code }}</td>
                            <td>{{ $subDepartment->name }}</td>
                            <td>
                                {{ $subDepartment->department?->division?->code }} — {{ $subDepartment->department?->name ?? '-' }}
                            </td>
                            <td>{{ $subDepartment->employees_count }}</td>
                            <td class="text-right">
                                <a href="{{ route('master.sub-departments.edit', $subDepartment) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.sub-departments.destroy', $subDepartment) }}" class="form-inline" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus sub-departemen ini?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">{{ __('Belum ada data sub-departemen.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-right">
                {{ $subDepartments->links() }}
            </div>
        </div>
    </div>
</x-app-layout>