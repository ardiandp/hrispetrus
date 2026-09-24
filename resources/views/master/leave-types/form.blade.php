@php($leaveType ??= null)

<div>
    <div class="form-group">
        <label for="code" class="control-label">{{ __('Kode') }}</label>
        <input id="code" name="code" type="text" value="{{ old('code', $leaveType?->code) }}" required maxlength="50"
            class="form-control">
        @error('code')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <label for="name" class="control-label">{{ __('Nama') }}</label>
        <input id="name" name="name" type="text" value="{{ old('name', $leaveType?->name) }}" required maxlength="255"
            class="form-control">
        @error('name')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <label for="quota_days" class="control-label">{{ __('Kuota (hari)') }}</label>
        <input id="quota_days" name="quota_days" type="number" step="0.5" min="0" max="365" value="{{ old('quota_days', $leaveType?->quota_days ?? 0) }}" required
            class="form-control">
        @error('quota_days')
            <ul class="list-unstyled text-danger"><li>{{ $message }}</li></ul>
        @enderror
    </div>

    <div class="form-group">
        <div class="checkbox">
            <label for="is_paid">
                <input id="is_paid" name="is_paid" type="checkbox" @checked(old('is_paid', $leaveType?->is_paid ?? true))>
                {{ __('Cuti Berbayar') }}
            </label>
        </div>
    </div>

    <div class="form-group">
        <div class="checkbox">
            <label for="is_active">
                <input id="is_active" name="is_active" type="checkbox" @checked(old('is_active', $leaveType?->is_active ?? true))>
                {{ __('Aktif') }}
            </label>
        </div>
    </div>
</div>