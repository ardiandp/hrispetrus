<x-app-layout>
    <x-slot name="title">{{ __('Dokumen HR') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Dokumen HR') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Unggah Dokumen') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="POST" action="{{ route('hr-documents.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <x-input-label for="title" :value="__('Judul')" />
                            <input id="title" type="text" name="title" required maxlength="191" value="{{ old('title') }}"
                                class="form-control">
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <x-input-label for="category" :value="__('Kategori')" />
                            <input id="category" type="text" name="category" maxlength="191" value="{{ old('category', 'Dokumen') }}"
                                class="form-control">
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <x-input-label for="file" :value="__('File (TXT, CSV, MD, atau PDF, maks. 10 MB)')" />
                            <input id="file" type="file" name="file" required class="form-control">
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <x-input-label for="access_role_id" :value="__('Akses Role (opsional)')" />
                            <select id="access_role_id" name="access_role_id" class="form-control">
                                <option value="">{{ __('Semua role') }}</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('access_role_id') == $role->id)>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <x-primary-button>{{ __('Unggah') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Daftar Dokumen') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Judul') }}</th>
                            <th>{{ __('Kategori') }}</th>
                            <th>{{ __('Konteks AI') }}</th>
                            <th>{{ __('Diunggah Oleh') }}</th>
                            <th>{{ __('Tanggal') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                <td>{{ $document->title }}</td>
                                <td>{{ $document->category }}</td>
                                <td>
                                    @if ($document->content_text)
                                        <span class="label label-success">Ya</span>
                                    @else
                                        <span class="label label-default">Tidak</span>
                                    @endif
                                </td>
                                <td>{{ $document->uploader?->name ?? '-' }}</td>
                                <td>{{ $document->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('hr-documents.destroy', $document) }}" onsubmit="return confirm('{{ __('Hapus dokumen ini?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">{{ __('Hapus') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    {{ __('Belum ada dokumen.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($documents->hasPages())
                <div class="text-center" style="margin-top: 15px;">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>