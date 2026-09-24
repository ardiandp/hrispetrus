@php($subDepartment ??= null)

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="department_id" class="control-label">{{ __('Departemen') }}</label>
            <select id="department_id" name="department_id" class="form-control">
                <option value="">— {{ __('Pilih Departemen (opsional)') }} —</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id', $subDepartment?->department_id) == $department->id)>
                        {{ $department->division?->code }} — {{ $department->code }} — {{ $department->name }}
                    </option>
                @endforeach
            </select>
            @error('department_id')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="code" class="control-label">{{ __('Kode') }}</label>
            <input id="code" name="code" type="text" value="{{ old('code', $subDepartment?->code) }}" required maxlength="50" class="form-control">
            @error('code')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="name" class="control-label">{{ __('Nama') }}</label>
    <input id="name" name="name" type="text" value="{{ old('name', $subDepartment?->name) }}" required maxlength="255" class="form-control">
    @error('name')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>