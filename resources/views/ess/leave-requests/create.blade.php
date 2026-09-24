<x-app-layout>
    <x-slot name="title">{{ __('Ajukan Cuti') }}</x-slot>

    <x-slot name="header">
        <h2>{{ __('Ajukan Cuti') }}</h2>
    </x-slot>

    <div class="row">
        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_title">
                    <h2>{{ __('Ajukan Cuti') }}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="POST" action="{{ route('ess.leave-requests.store') }}"
                        x-data='{
                            leaveTypes: @json($leaveTypes),
                            selected: parseInt(old("leave_type_id", "")) || 0,
                        }'>
                        @csrf

                        <div class="form-group">
                            <label for="leave_type_id" class="control-label">{{ __('Jenis Cuti') }}</label>
                            <select id="leave_type_id" name="leave_type_id" required x-model.number="selected" class="form-control">
                                <option value="" disabled selected>{{ __('Pilih jenis cuti') }}</option>
                                @foreach ($leaveTypes as $leaveType)
                                    <option value="{{ $leaveType['id'] }}" @selected(old('leave_type_id') == $leaveType['id'])>
                                        {{ $leaveType['name'] }} ({{ $leaveType['is_quota'] ? __('sisa').' '.number_format($leaveType['available_days'], 1).' '.__('hari') : __('tanpa kuota') }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="help-block">
                                <span x-show="selected" x-text="'{{ __('Sisa kuota') }}: ' + (leaveTypes.find(t => t.id === selected)?.available_days ?? 0)"></span>
                            </p>
                            @error('leave_type_id')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date" class="control-label">{{ __('Tanggal Mulai') }}</label>
                                    <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}" required min="{{ now()->toDateString() }}" class="form-control">
                                    @error('start_date')
                                        <span class="help-block text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date" class="control-label">{{ __('Tanggal Selesai') }}</label>
                                    <input id="end_date" name="end_date" type="date" value="{{ old('end_date') }}" required min="{{ now()->toDateString() }}" class="form-control">
                                    @error('end_date')
                                        <span class="help-block text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="reason" class="control-label">{{ __('Alasan') }}</label>
                            <textarea id="reason" name="reason" rows="4" required maxlength="1000" class="form-control">{{ old('reason') }}</textarea>
                            @error('reason')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">{{ __('Kirim Pengajuan') }}</button>
                            <a href="{{ route('ess.leave-requests.index') }}" class="btn btn-default">{{ __('Batal') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>