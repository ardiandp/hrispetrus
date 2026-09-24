<x-app-layout>
    <x-slot name="title">{{ __('Karyawan') }}</x-slot>

    <x-slot name="header">
        <h2 class="pull-left">{{ __('Karyawan') }}</h2>
        <a href="{{ route('master.employees.create') }}" class="btn btn-primary pull-right">
            {{ __('Tambah Karyawan') }}
        </a>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('master.employees.index') }}" class="form-horizontal">
        <div class="x_panel">
            <div class="x_title">
                <h2>{{ __('Filter') }}</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <div class="col-md-3 col-sm-12">
                        <div class="form-group">
                            <label for="search" class="control-label">{{ __('Cari NIK / Nama') }}</label>
                            <input id="search" name="search" type="text" value="{{ request('search') }}" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-12">
                        <div class="form-group">
                            <label for="division_id" class="control-label">{{ __('Divisi') }}</label>
                            <select id="division_id" name="division_id" class="form-control">
                                <option value="">— {{ __('Semua') }} —</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}" @selected(request('division_id') == $division->id)>{{ $division->code }} — {{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-12">
                        <div class="form-group">
                            <label for="status" class="control-label">{{ __('Status') }}</label>
                            <select id="status" name="status" class="form-control">
                                <option value="">— {{ __('Semua') }} —</option>
                                <option value="active" @selected(request('status') === 'active')>{{ __('Aktif') }}</option>
                                <option value="inactive" @selected(request('status') === 'inactive')>{{ __('Nonaktif') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-12">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Filter') }}
                            </button>
                            @if (request()->hasAny(['search', 'division_id', 'status']))
                                <a href="{{ route('master.employees.index') }}" class="btn btn-default">
                                    {{ __('Reset') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Daftar Karyawan') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('NIK') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Divisi') }}</th>
                        <th>{{ __('Departemen') }}</th>
                        <th>{{ __('Jabatan') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->nik }}</td>
                            <td>{{ $employee->full_name }}</td>
                            <td>{{ $employee->division?->name ?? '-' }}</td>
                            <td>{{ $employee->department?->name ?? '-' }}</td>
                            <td>{{ $employee->position?->name ?? '-' }}</td>
                            <td>
                                @if ($employee->is_active)
                                    <span class="label label-success">{{ __('Aktif') }}</span>
                                @else
                                    <span class="label label-danger">{{ __('Nonaktif') }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('master.employees.show', $employee) }}" class="btn btn-xs btn-primary">{{ __('Lihat') }}</a>
                                <a href="{{ route('master.employees.edit', $employee) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.employees.destroy', $employee) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus karyawan dan akunnya?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                {{ __('Belum ada data karyawan.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-right">
                {{ $employees->links() }}
            </div>
        </div>
    </div>
</x-app-layout>