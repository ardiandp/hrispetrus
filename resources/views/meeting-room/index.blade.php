<x-app-layout>
    <x-slot name="title">{{ __('Meeting Room') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Meeting Room') }}</h2>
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
            <h2>{{ __('Ruangan Tersedia') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="row">
                @forelse ($rooms as $room)
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>{{ $room->name }}</h2>
                                @if ($room->capacity)
                                    <span class="pull-right text-muted">{{ $room->capacity }} {{ __('kursi') }}</span>
                                @endif
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                @if ($room->location)
                                    <p class="text-muted">{{ $room->location }}</p>
                                @endif

                                @if ($room->bookings->isNotEmpty())
                                    <p class="text-muted text-uppercase">{{ __('Jadwal terdekat') }}</p>
                                    <ul class="list-unstyled">
                                        @foreach ($room->bookings as $booking)
                                            <li class="text-muted">
                                                {{ $booking->title }} · {{ $booking->meeting_date->translatedFormat('d M') }} {{ $booking->start_time->format('H:i') }}–{{ $booking->end_time->format('H:i') }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <details>
                                    <summary class="btn btn-block btn-primary">{{ __('Pesan Ruangan') }}</summary>
                                    <form method="POST" action="{{ route('meeting-room.book') }}" style="margin-top: 10px;">
                                        @csrf
                                        <input type="hidden" name="meeting_room_id" value="{{ $room->id }}">

                                        <div class="form-group">
                                            <label for="title_{{ $room->id }}" class="control-label">{{ __('Agenda') }}</label>
                                            <input id="title_{{ $room->id }}" name="title" type="text" required maxlength="191" class="form-control" placeholder="{{ __('Judul rapat') }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="meeting_date_{{ $room->id }}" class="control-label">{{ __('Tanggal') }}</label>
                                            <input id="meeting_date_{{ $room->id }}" name="meeting_date" type="date" required class="form-control">
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label for="start_time_{{ $room->id }}" class="control-label">{{ __('Mulai') }}</label>
                                                    <input id="start_time_{{ $room->id }}" name="start_time" type="time" required class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label for="end_time_{{ $room->id }}" class="control-label">{{ __('Selesai') }}</label>
                                                    <input id="end_time_{{ $room->id }}" name="end_time" type="time" required class="form-control">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="notes_{{ $room->id }}" class="control-label">{{ __('Catatan') }}</label>
                                            <textarea id="notes_{{ $room->id }}" name="notes" rows="2" class="form-control"></textarea>
                                        </div>

                                        @error('meeting_room_id')
                                            <p class="text-danger">Ruangan sudah dipesan pada waktu tersebut. Silakan pilih waktu atau ruangan lain.</p>
                                        @enderror

                                        <button type="submit" class="btn btn-primary btn-block">{{ __('Simpan Pemesanan') }}</button>
                                    </form>
                                </details>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-sm-12">
                        <div class="alert alert-info">{{ __('Belum ada ruangan tersedia.') }}</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Pemesanan Saya') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Agenda') }}</th>
                            <th>{{ __('Ruangan') }}</th>
                            <th>{{ __('Waktu') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($myBookings as $booking)
                            <tr>
                                <td>{{ $booking->title }}</td>
                                <td>{{ $booking->room?->name ?? '-' }}</td>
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
                                        <form method="POST" action="{{ route('meeting-room.cancel', $booking) }}" onsubmit="return confirm('{{ __('Batalkan pemesanan ini?') }}')">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-danger">{{ __('Batalkan') }}</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('Belum ada pemesanan.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>