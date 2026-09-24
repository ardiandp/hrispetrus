<x-app-layout>
    <x-slot name="title">{{ __('Kelola Meeting Room') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Kelola Meeting Room') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('error') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Data Ruangan') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Nama') }}</th>
                            <th>{{ __('Lokasi') }}</th>
                            <th>{{ __('Kapasitas') }}</th>
                            <th>{{ __('Jadwal Aktif') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $room)
                            <tr>
                                <td>{{ $room->name }}</td>
                                <td>{{ $room->location ?? '-' }}</td>
                                <td>{{ $room->capacity ?? '-' }}</td>
                                <td>{{ $room->active_bookings_count }}</td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('meeting-room.admin.rooms.destroy', $room) }}" onsubmit="return confirm('{{ __('Hapus ruangan ini?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">{{ __('Hapus') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('Belum ada ruangan.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <details>
                <summary class="btn btn-block btn-info">{{ __('+ Tambah Ruangan') }}</summary>
                <form method="POST" action="{{ route('meeting-room.admin.rooms.store') }}" style="margin-top: 10px;">
                    @csrf
                    <div class="row">
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="name" :value="__('Nama Ruangan')" />
                                <x-text-input id="name" name="name" type="text" :value="old('name')" required />
                                <x-input-error :messages="$errors->get('name')" />
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="location" :value="__('Lokasi')" />
                                <x-text-input id="location" name="location" type="text" :value="old('location')" />
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="capacity" :value="__('Kapasitas')" />
                                <x-text-input id="capacity" name="capacity" type="number" min="1" :value="old('capacity')" />
                                <x-input-error :messages="$errors->get('capacity')" />
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 25px;">{{ __('Simpan') }}</button>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <x-input-label for="description" :value="__('Deskripsi')" />
                                <textarea id="description" name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </details>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Pemesanan') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Agenda') }}</th>
                            <th>{{ __('Ruangan') }}</th>
                            <th>{{ __('Pemesan') }}</th>
                            <th>{{ __('Waktu') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $booking->title }}</td>
                                <td>{{ $booking->room?->name ?? '-' }}</td>
                                <td>{{ $booking->booker?->name ?? '-' }}</td>
                                <td>
                                    {{ $booking->meeting_date->translatedFormat('d M Y') }} {{ $booking->start_time->format('H:i') }}–{{ $booking->end_time->format('H:i') }}
                                </td>
                                <td>
                                    @if ($booking->status === 'booked')
                                        <span class="label label-success">{{ __('Terpesan') }}</span>
                                    @else
                                        <span class="label label-default">{{ __('Dibatalkan') }}</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if ($booking->status === 'booked')
                                        <form method="POST" action="{{ route('meeting-room.admin.cancel', $booking) }}" onsubmit="return confirm('{{ __('Batalkan pemesanan ini?') }}')">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-danger">{{ __('Batalkan') }}</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ __('Belum ada pemesanan.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>