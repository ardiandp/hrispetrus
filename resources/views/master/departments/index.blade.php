<x-app-layout>
    <x-slot name="title">{{ __('Departemen') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Departemen') }}</h2>
        <a href="{{ route('master.departments.create') }}" class="btn btn-primary pull-right">{{ __('Tambah Departemen') }}</a>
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
            <h2>{{ __('Daftar Departemen') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Divisi') }}</th>
                        <th>{{ __('Sub-Departemen') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td>{{ $department->code }}</td>
                            <td>{{ $department->name }}</td>
                            <td>{{ $department->division?->name ?? '-' }}</td>
                            <td>{{ $department->sub_departments_count }}</td>
                            <td class="text-right">
                                <a href="{{ route('master.departments.edit', $department) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.departments.destroy', $department) }}" class="form-inline" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus departemen ini?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">{{ __('Belum ada data departemen.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-right">
                {{ $departments->links() }}
            </div>
        </div>
    </div>
</x-app-layout>