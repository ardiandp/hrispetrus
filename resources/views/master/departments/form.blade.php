@php($department ??= null)

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="division_id" class="control-label">{{ __('Divisi') }}</label>
            <select id="division_id" name="division_id" class="form-control">
                <option value="">— {{ __('Pilih Divisi (opsional)') }} —</option>
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}" @selected(old('division_id', $department?->division_id) == $division->id)>
                        {{ $division->code }} — {{ $division->name }}
                    </option>
                @endforeach
            </select>
            @error('division_id')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="code" class="control-label">{{ __('Kode') }}</label>
            <input id="code" name="code" type="text" value="{{ old('code', $department?->code) }}" required maxlength="50" class="form-control">
            @error('code')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="name" class="control-label">{{ __('Nama') }}</label>
    <input id="name" name="name" type="text" value="{{ old('name', $department?->name) }}" required maxlength="255" class="form-control">
    @error('name')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>