<x-app-layout>
    <x-slot name="title">{{ __('Buat Pelatihan') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Buat Pelatihan') }}</h2>
    </x-slot>

    <div class="row">
        <div class="col-md-8 col-md-offset-2 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Form Pelatihan') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="POST" action="{{ route('training.admin.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <x-input-label for="title" :value="__('Judul Pelatihan')" />
                            <x-text-input id="title" name="title" type="text" :value="old('title')" required autofocus />
                            <x-input-error :messages="$errors->get('title')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="provider" :value="__('Penyelenggara')" />
                            <x-text-input id="provider" name="provider" type="text" :value="old('provider')" />
                            <x-input-error :messages="$errors->get('provider')" />
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <x-input-label for="start_date" :value="__('Tanggal Mulai')" />
                                    <x-text-input id="start_date" name="start_date" type="date" :value="old('start_date')" />
                                    <x-input-error :messages="$errors->get('start_date')" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <x-input-label for="end_date" :value="__('Tanggal Selesai')" />
                                    <x-text-input id="end_date" name="end_date" type="date" :value="old('end_date')" />
                                    <x-input-error :messages="$errors->get('end_date')" />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <x-input-label for="description" :value="__('Deskripsi')" />
                            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="material" :value="__('Materi (PDF)')" />
                            <input id="material" name="material" type="file" accept="application/pdf" class="form-control">
                            <x-input-error :messages="$errors->get('material')" />
                        </div>

                        <div class="text-right">
                            <a href="{{ route('training.admin.index') }}" class="btn btn-default">{{ __('Batal') }}</a>
                            <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>