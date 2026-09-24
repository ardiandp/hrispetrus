@php($position ??= null)

<div>
    <div class="form-group">
        <label for="code" class="control-label">{{ __('Kode') }}</label>
        <input id="code" name="code" type="text" value="{{ old('code', $position?->code) }}" required maxlength="50"
            class="form-control">
        @error('code')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <label for="name" class="control-label">{{ __('Nama') }}</label>
        <input id="name" name="name" type="text" value="{{ old('name', $position?->name) }}" required maxlength="255"
            class="form-control">
        @error('name')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <label for="description" class="control-label">{{ __('Keterangan') }}</label>
        <textarea id="description" name="description" rows="3" maxlength="500"
            class="form-control">{{ old('description', $position?->description) }}</textarea>
        @error('description')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>
</div>