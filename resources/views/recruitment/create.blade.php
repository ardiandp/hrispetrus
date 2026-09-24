<x-app-layout>
    <x-slot name="title">{{ __('Buat Permintaan Rekrutmen') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Buat Permintaan Rekrutmen') }}</h2>
    </x-slot>

    <div class="row">
        <div class="col-md-8 col-md-offset-2 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Form Permintaan Rekrutmen') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="POST" action="{{ route('recruitment.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <x-input-label for="job_title" :value="__('Judul Lowongan')" />
                                    <input id="job_title" type="text" name="job_title" required maxlength="191" value="{{ old('job_title') }}" class="form-control">
                                    <x-input-error :messages="$errors->get('job_title')" />
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <x-input-label for="quota" :value="__('Jumlah Kebutuhan')" />
                                    <input id="quota" type="number" name="quota" required min="1" max="100" value="{{ old('quota', 1) }}" class="form-control">
                                    <x-input-error :messages="$errors->get('quota')" />
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <x-input-label for="position_id" :value="__('Jabatan Terkait (opsional)')" />
                                    <select id="position_id" name="position_id" class="form-control">
                                        <option value="">{{ __('Tidak ada') }}</option>
                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}" @selected(old('position_id') == $position->id)>{{ $position->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('position_id')" />
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <x-input-label for="department_id" :value="__('Departemen (opsional)')" />
                                    <select id="department_id" name="department_id" class="form-control">
                                        <option value="">{{ __('Tidak ada') }}</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('department_id')" />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <x-input-label for="description" :value="__('Deskripsi Pekerjaan')" />
                            <textarea id="description" name="description" rows="4" maxlength="5000" class="form-control">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="requirements" :value="__('Persyaratan')" />
                            <textarea id="requirements" name="requirements" rows="4" maxlength="5000" class="form-control">{{ old('requirements') }}</textarea>
                            <x-input-error :messages="$errors->get('requirements')" />
                        </div>

                        <div class="text-right">
                            <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>