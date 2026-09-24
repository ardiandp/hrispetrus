<x-app-layout>
    <x-slot name="title">{{ __('Import Absensi') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Import Absensi') }}</h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            {{ session('warning') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            <ul class="list-unstyled text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('importErrors'))
        <div class="alert alert-warning alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            <h3 class="font-bold">{{ __('Baris yang dilewati') }}</h3>
            <ul class="list-unstyled text-muted">
                @foreach (session('importErrors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Unggah File CSV') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="text-muted">{{ __('Kolom pertama harus berisi header, minimal: nik, date, clock_in, clock_out.') }}</p>

                    <form method="POST" action="{{ route('attendance.admin.import.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file" class="control-label">{{ __('File') }}</label>
                            <input id="file" name="file" type="file" accept=".csv,.txt" required class="form-control">
                            @error('file')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            {{ __('Import') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Format File') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <pre class="well well-sm">nik,date,clock_in,clock_out,status,device_source,remarks
KRY-001,2026-09-01,08:05:00,17:00:00,late,device_1,Biasa
KRY-001,2026-09-02,08:00:00,17:10:00,present,device_1,</pre>
                    <ul class="text-muted">
                        <li>{{ __('Status: present, late, atau absent. Jika dikosongkan dihitung otomatis dari jam masuk + shift.') }}</li>
                        <li>{{ __('Satu baris per karyawan per tanggal; baris dengan NIK sama dan tanggal sama akan diperbarui.') }}</li>
                        <li>{{ __('NIK yang tidak terdaftar akan dilewati.') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>