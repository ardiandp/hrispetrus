<x-app-layout>
    <x-slot name="title">{{ __('GA Log Book') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('GA Log Book') }}</h2>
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
            <h2>{{ __('Riwayat Surat & Paket') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="GET" action="{{ route('ga-log-book.index') }}" class="form-inline">
                <div class="form-group">
                    <select name="type" class="form-control">
                        <option value="">{{ __('Semua jenis') }}</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <select name="year" class="form-control">
                        <option value="">{{ __('Semua tahun') }}</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected(request('year') === (string) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-default">{{ __('Filter') }}</button>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Nomor') }}</th>
                            <th>{{ __('Jenis') }}</th>
                            <th>{{ __('Perihal') }}</th>
                            <th>{{ __('Pihak Terkait') }}</th>
                            <th>{{ __('Tanggal') }}</th>
                            <th>{{ __('Lampiran') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($entries as $entry)
                            <tr>
                                <td>{{ $entry->document_number ?? '-' }}</td>
                                <td>
                                    @php
                                        $badge = [
                                            'surat_masuk' => 'label label-info',
                                            'surat_keluar' => 'label label-primary',
                                            'paket_masuk' => 'label label-success',
                                            'paket_keluar' => 'label label-warning',
                                        ];
                                    @endphp
                                    <span class="{{ $badge[$entry->document_type->value] ?? 'label label-default' }}">
                                        {{ $entry->document_type->name }}
                                    </span>
                                </td>
                                <td>{{ $entry->subject }}</td>
                                <td class="text-muted">{{ $entry->related_party ?? '-' }}</td>
                                <td>{{ $entry->entry_date->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if ($entry->attachment_path)
                                        <a href="{{ route('ga-log-book.download', $entry) }}" class="btn btn-xs btn-primary">{{ __('Unduh') }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('ga-log-book.destroy', $entry) }}" onsubmit="return confirm('{{ __('Hapus entri ini?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">{{ __('Hapus') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ __('Belum ada entri.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-right">
                {{ $entries->links() }}
            </div>
        </div>
    </div>

    <div class="x_panel">
        <details>
            <summary class="btn btn-info btn-block">{{ __('+ Catat Surat / Paket Baru') }}</summary>
            <div class="x_content">
                <form method="POST" action="{{ route('ga-log-book.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="document_type" :value="__('Jenis')" />
                                <select id="document_type" name="document_type" required class="form-control">
                                    @foreach ($types as $type)
                                        <option value="{{ $type->value }}" @selected(old('document_type') === $type->value)>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('document_type')" />
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="subject" :value="__('Perihal')" />
                                <x-text-input id="subject" name="subject" type="text" :value="old('subject')" required />
                                <x-input-error :messages="$errors->get('subject')" />
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="related_party" :value="__('Pihak Terkait')" />
                                <x-text-input id="related_party" name="related_party" type="text" :value="old('related_party')" />
                                <x-input-error :messages="$errors->get('related_party')" />
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="entry_date" :value="__('Tanggal')" />
                                <x-text-input id="entry_date" name="entry_date" type="date" :value="old('entry_date')" required />
                                <x-input-error :messages="$errors->get('entry_date')" />
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <x-input-label for="attachment" :value="__('Lampiran')" />
                                <input id="attachment" name="attachment" type="file" class="form-control">
                                <x-input-error :messages="$errors->get('attachment')" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <x-input-label for="notes" :value="__('Catatan')" />
                                <textarea id="notes" name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </details>
    </div>
</x-app-layout>