@php
    $employee ??= null;
@endphp

@php
    $divisionOptions = $divisions->map(fn ($division) => ['id' => $division->id, 'label' => "{$division->code} — {$division->name}"])->values();
    $departmentOptions = $departments->map(fn ($department) => ['id' => $department->id, 'division_id' => $department->division_id, 'label' => "{$department->code} — {$department->name}"])->values();
    $subDepartmentOptions = $subDepartments->map(fn ($subDepartment) => ['id' => $subDepartment->id, 'department_id' => $subDepartment->department_id, 'label' => "{$subDepartment->code} — {$subDepartment->name}"])->values();
@endphp

<div x-data="{
    divisionId: @js(old('division_id', $employee?->division_id) ?? null),
    departmentId: @js(old('department_id', $employee?->department_id) ?? null),
    subDepartmentId: @js(old('sub_department_id', $employee?->sub_department_id) ?? null),
    divisions: {{ Illuminate\Support\Js::from($divisionOptions) }},
    departments: {{ Illuminate\Support\Js::from($departmentOptions) }},
    subDepartments: {{ Illuminate\Support\Js::from($subDepartmentOptions) }},
    get filteredDepartments() {
        return this.divisionId ? this.departments.filter((department) => department.division_id == this.divisionId) : this.departments;
    },
    get filteredSubDepartments() {
        return this.departmentId ? this.subDepartments.filter((subDepartment) => subDepartment.department_id == this.departmentId) : this.subDepartments;
    },
}">
    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Data Pribadi') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="nik" class="control-label">{{ __('NIK') }}</label>
                        <input id="nik" name="nik" type="text" value="{{ old('nik', $employee?->nik) }}" required maxlength="50"
                            class="form-control">
                        @error('nik')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="full_name" class="control-label">{{ __('Nama Lengkap') }}</label>
                        <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $employee?->full_name) }}" required maxlength="255"
                            class="form-control">
                        @error('full_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="gender" class="control-label">{{ __('Jenis Kelamin') }}</label>
                        <select id="gender" name="gender" class="form-control">
                            <option value="">— {{ __('Pilih (opsional)') }} —</option>
                            <option value="Laki-laki" @selected(old('gender', $employee?->gender) === 'Laki-laki')>{{ __('Laki-laki') }}</option>
                            <option value="Perempuan" @selected(old('gender', $employee?->gender) === 'Perempuan')>{{ __('Perempuan') }}</option>
                        </select>
                        @error('gender')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="birth_date" class="control-label">{{ __('Tanggal Lahir') }}</label>
                        <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $employee?->birth_date?->format('Y-m-d')) }}"
                            class="form-control">
                        @error('birth_date')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="mobile_phone" class="control-label">{{ __('No. HP') }}</label>
                        <input id="mobile_phone" name="mobile_phone" type="text" value="{{ old('mobile_phone', $employee?->mobile_phone) }}" maxlength="20"
                            class="form-control">
                        @error('mobile_phone')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="photo" class="control-label">{{ __('Foto (JPG/PNG, maks. 2MB)') }}</label>
                        @if ($employee?->photo_path)
                            <p class="text-muted">
                                {{ __('Foto saat ini:') }}
                                <a href="{{ asset('storage/'.$employee->photo_path) }}" target="_blank">{{ __('Lihat') }}</a>
                            </p>
                        @endif
                        <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png" class="form-control">
                        @error('photo')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Data Organisasi') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="division_id" class="control-label">{{ __('Divisi') }}</label>
                        <select id="division_id" name="division_id" x-model="divisionId" @change="departmentId = null; subDepartmentId = null;"
                            class="form-control">
                            <option :value="null">— {{ __('Pilih (opsional)') }} —</option>
                            <template x-for="division in divisions" :key="division.id">
                                <option :value="division.id" x-text="division.label"></option>
                            </template>
                        </select>
                        @error('division_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="department_id" class="control-label">{{ __('Departemen') }}</label>
                        <select id="department_id" name="department_id" x-model="departmentId" @change="subDepartmentId = null;"
                            class="form-control">
                            <option :value="null">— {{ __('Pilih (opsional)') }} —</option>
                            <template x-for="department in filteredDepartments" :key="department.id">
                                <option :value="department.id" x-text="department.label"></option>
                            </template>
                        </select>
                        @error('department_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="sub_department_id" class="control-label">{{ __('Sub-Departemen') }}</label>
                        <select id="sub_department_id" name="sub_department_id" x-model="subDepartmentId"
                            class="form-control">
                            <option :value="null">— {{ __('Pilih (opsional)') }} —</option>
                            <template x-for="subDepartment in filteredSubDepartments" :key="subDepartment.id">
                                <option :value="subDepartment.id" x-text="subDepartment.label"></option>
                            </template>
                        </select>
                        @error('sub_department_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="position_id" class="control-label">{{ __('Jabatan') }}</label>
                        <select id="position_id" name="position_id" class="form-control">
                            <option value="">— {{ __('Pilih (opsional)') }} —</option>
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}" @selected(old('position_id', $employee?->position_id) == $position->id)>
                                    {{ $position->code }} — {{ $position->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('position_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="manager_id" class="control-label">{{ __('Atasan Langsung') }}</label>
                        <select id="manager_id" name="manager_id" class="form-control">
                            <option value="">— {{ __('Pilih (opsional)') }} —</option>
                            @foreach ($managers as $manager)
                                <option value="{{ $manager->id }}" @selected(old('manager_id', $employee?->manager_id) == $manager->id)>
                                    {{ $manager->nik }} — {{ $manager->full_name }}@if ($manager->position?->name) ({{ $manager->position->name }})@endif
                                </option>
                            @endforeach
                        </select>
                        @error('manager_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="shift_id" class="control-label">{{ __('Shift') }}</label>
                        <select id="shift_id" name="shift_id" class="form-control">
                            <option value="">— {{ __('Pilih (opsional)') }} —</option>
                            @foreach ($shifts as $shift)
                                <option value="{{ $shift->id }}" @selected(old('shift_id', $employee?->shift_id) == $shift->id)>
                                    {{ $shift->code }} — {{ $shift->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('shift_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="join_date" class="control-label">{{ __('Tanggal Bergabung') }}</label>
                        <input id="join_date" name="join_date" type="date" value="{{ old('join_date', $employee?->join_date?->format('Y-m-d')) }}"
                            class="form-control">
                        @error('join_date')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="resignation_date" class="control-label">{{ __('Tanggal Keluar') }}</label>
                        <input id="resignation_date" name="resignation_date" type="date" value="{{ old('resignation_date', $employee?->resignation_date?->format('Y-m-d')) }}"
                            class="form-control">
                        @error('resignation_date')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12 col-sm-12">
                    <div class="form-group">
                        <div class="checkbox">
                            <label>
                                <input id="is_active" name="is_active" type="checkbox" @checked(old('is_active', $employee?->is_active ?? true))>
                                {{ __('Aktif') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>{{ __('Akun Login (Opsional)') }}</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <p class="text-muted">{{ __('Isi email dan kata sandi untuk membuat atau memperbarui akun login karyawan.') }}</p>

            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="email" class="control-label">{{ __('Email') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $employee?->user?->email) }}" maxlength="255"
                            class="form-control">
                        @error('email')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="password" class="control-label">{{ __('Kata Sandi') }}</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                            class="form-control">
                        @error('password')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="role_id" class="control-label">{{ __('Peran') }}</label>
                        <select id="role_id" name="role_id" class="form-control">
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id', $employee?->user?->role_id) == $role->id)>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>