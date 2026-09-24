@php($shift ??= null)

<div>
    <div class="form-group">
        <label for="code" class="control-label">{{ __('Kode') }}</label>
        <input id="code" name="code" type="text" value="{{ old('code', $shift?->code) }}" required maxlength="50"
            class="form-control">
        @error('code')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <label for="name" class="control-label">{{ __('Nama') }}</label>
        <input id="name" name="name" type="text" value="{{ old('name', $shift?->name) }}" required maxlength="255"
            class="form-control">
        @error('name')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="start_time" class="control-label">{{ __('Jam Masuk') }}</label>
                <input id="start_time" name="start_time" type="time" value="{{ old('start_time', $shift ? substr($shift->start_time, 0, 5) : '') }}" required
                    class="form-control">
                @error('start_time')
                    <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="end_time" class="control-label">{{ __('Jam Pulang') }}</label>
                <input id="end_time" name="end_time" type="time" value="{{ old('end_time', $shift ? substr($shift->end_time, 0, 5) : '') }}" required
                    class="form-control">
                @error('end_time')
                    <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="break_start" class="control-label">{{ __('Mulai Istirahat') }}</label>
                <input id="break_start" name="break_start" type="time" value="{{ old('break_start', $shift?->break_start ? substr($shift->break_start, 0, 5) : '') }}"
                    class="form-control">
                @error('break_start')
                    <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="break_end" class="control-label">{{ __('Selesai Istirahat') }}</label>
                <input id="break_end" name="break_end" type="time" value="{{ old('break_end', $shift?->break_end ? substr($shift->break_end, 0, 5) : '') }}"
                    class="form-control">
                @error('break_end')
                    <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <div class="checkbox">
            <label for="is_active">
                <input id="is_active" name="is_active" type="checkbox" @checked(old('is_active', $shift?->is_active ?? true))>
                {{ __('Aktif') }}
            </label>
        </div>
    </div>
</div>