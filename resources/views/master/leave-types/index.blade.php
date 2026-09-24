<x-app-layout>
    <x-slot name="title">{{ __('Tipe Cuti') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Tipe Cuti') }}</h2>
        <a href="{{ route('master.leave-types.create') }}" class="btn btn-primary">{{ __('Tambah Tipe Cuti') }}</a>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Data Tipe Cuti') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Kuota (hari)') }}</th>
                        <th>{{ __('Berbayar') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaveTypes as $leaveType)
                        <tr>
                            <td>{{ $leaveType->code }}</td>
                            <td>{{ $leaveType->name }}</td>
                            <td>{{ rtrim(rtrim($leaveType->quota_days, '0'), '.') }}</td>
                            <td>
                                {{ $leaveType->is_paid ? __('Ya') : __('Tidak') }}
                            </td>
                            <td>
                                @if ($leaveType->is_active)
                                    <span class="label label-success">{{ __('Aktif') }}</span>
                                @else
                                    <span class="label label-default">{{ __('Nonaktif') }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('master.leave-types.edit', $leaveType) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.leave-types.destroy', $leaveType) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus tipe cuti ini?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                {{ __('Belum ada data tipe cuti.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $leaveTypes->links() }}
        </div>
    </div>
</x-app-layout>