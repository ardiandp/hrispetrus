<x-app-layout>
    <x-slot name="title">{{ __('Shift') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Shift') }}</h2>
        <a href="{{ route('master.shifts.create') }}" class="btn btn-primary">{{ __('Tambah Shift') }}</a>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Data Shift') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Jam Kerja') }}</th>
                        <th>{{ __('Istirahat') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-right">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($shifts as $shift)
                        <tr>
                            <td>{{ $shift->code }}</td>
                            <td>{{ $shift->name }}</td>
                            <td>
                                {{ substr($shift->start_time, 0, 5) }} – {{ substr($shift->end_time, 0, 5) }}
                            </td>
                            <td>
                                @if ($shift->break_start)
                                    {{ substr($shift->break_start, 0, 5) }} – {{ substr($shift->break_end, 0, 5) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($shift->is_active)
                                    <span class="label label-success">{{ __('Aktif') }}</span>
                                @else
                                    <span class="label label-default">{{ __('Nonaktif') }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('master.shifts.edit', $shift) }}" class="btn btn-xs btn-primary">{{ __('Edit') }}</a>

                                <form method="POST" action="{{ route('master.shifts.destroy', $shift) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('{{ __('Yakin ingin menghapus shift ini?') }}')" class="btn btn-xs btn-danger">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                {{ __('Belum ada data shift.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $shifts->links() }}
        </div>
    </div>
</x-app-layout>