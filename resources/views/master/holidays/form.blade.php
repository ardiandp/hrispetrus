@php($holiday ??= null)

<div>
    <div class="form-group">
        <label for="name" class="control-label">{{ __('Nama Libur') }}</label>
        <input id="name" name="name" type="text" value="{{ old('name', $holiday?->name) }}" required maxlength="255"
            class="form-control">
        @error('name')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <label for="date" class="control-label">{{ __('Tanggal') }}</label>
        <input id="date" name="date" type="date" value="{{ old('date', $holiday?->date?->format('Y-m-d')) }}" required
            class="form-control">
        @error('date')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <div class="checkbox">
            <label for="is_recurring">
                <input id="is_recurring" name="is_recurring" type="checkbox" @checked(old('is_recurring', $holiday?->is_recurring ?? false))>
                {{ __('Berulang Setiap Tahun') }}
            </label>
        </div>
    </div>
</div>