<x-app-layout>
    <x-slot name="title">{{ __('Ubah Tipe Cuti') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Ubah Tipe Cuti') }}</h2>
    </x-slot>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Ubah Tipe Cuti') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="POST" action="{{ route('master.leave-types.update', $leaveType) }}">
                @csrf
                @method('PUT')

                @include('master.leave-types.form')

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                    <a href="{{ route('master.leave-types.index') }}" class="btn btn-default">{{ __('Batal') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>