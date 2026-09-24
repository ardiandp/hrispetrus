@php($division ??= null)

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="code" class="control-label">{{ __('Kode') }}</label>
            <input id="code" name="code" type="text" value="{{ old('code', $division?->code) }}" required maxlength="50" class="form-control">
            @error('code')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="name" class="control-label">{{ __('Nama') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name', $division?->name) }}" required maxlength="255" class="form-control">
            @error('name')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="description" class="control-label">{{ __('Keterangan') }}</label>
    <textarea id="description" name="description" rows="3" maxlength="500" class="form-control">{{ old('description', $division?->description) }}</textarea>
    @error('description')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>