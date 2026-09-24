<x-app-layout>
    <x-slot name="title">{{ __('Ubah Divisi') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Ubah Divisi') }}</h2>
    </x-slot>

    <div class="row">
        <div class="col-md-8 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Ubah Divisi') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="POST" action="{{ route('master.divisions.update', $division) }}">
                        @csrf
                        @method('PUT')

                        @include('master.divisions.form')

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                            <a href="{{ route('master.divisions.index') }}" class="btn btn-default">{{ __('Batal') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>