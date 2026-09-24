<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Role;
use App\Models\Shift;
use App\Models\SubDepartment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::query()->with(['division', 'department', 'position', 'manager']);

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($query) use ($search) {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->integer('division_id'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->string('status') === 'active');
        }

        return view('master.employees.index', [
            'employees' => $query->orderBy('nik')->paginate(10)->withQueryString(),
            'divisions' => Division::orderBy('code')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.employees.create', $this->formOptions());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request)
    {
        $user = null;

        if ($request->filled('email')) {
            $roleId = $request->input('role_id') ?? Role::where('slug', 'employee')->value('id');

            $user = User::create([
                'name' => $request->validated('full_name'),
                'email' => $request->validated('email'),
                'password' => $request->validated('password'),
                'role_id' => $roleId,
                'is_active' => true,
            ]);
            $user->markEmailAsVerified();
        }

        $employeeData = $request->safe()->except(['photo', 'email', 'password', 'role_id']);

        if ($request->hasFile('photo')) {
            $employeeData['photo_path'] = $request->file('photo')->store('employees/photos', 'public');
        }

        $employee = Employee::create($employeeData + ['user_id' => $user?->id]);

        return redirect()
            ->route('master.employees.index')
            ->with('success', __('Karyawan berhasil ditambahkan.').($user ? ' '.__('Akun login dibuat.') : ''));
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return view('master.employees.show', [
            'employee' => $employee->load([
                'user.role',
                'division',
                'department',
                'subDepartment',
                'position',
                'manager',
                'shift',
            ]),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view('master.employees.edit', [
            'employee' => $employee->load(['user.role']),
            ...$this->formOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $user = $employee->user;

        if ($request->filled('email')) {
            $roleId = $request->input('role_id') ?? Role::where('slug', 'employee')->value('id');
            $userData = [
                'name' => $request->validated('full_name'),
                'email' => $request->validated('email'),
                'role_id' => $roleId,
                'is_active' => true,
            ];

            if ($request->filled('password')) {
                $userData['password'] = $request->validated('password');
            }

            $user = $employee->user ?? new User(['id' => null]);
            $user->fill($userData);

            $isNewUser = ! $employee->user_id;
            $user->save();

            if ($isNewUser || $user->wasChanged('email')) {
                $user->markEmailAsVerified();
            }
        }

        $employeeData = $request->safe()->except(['photo', 'email', 'password', 'role_id']);

        if ($request->hasFile('photo')) {
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }

            $employeeData['photo_path'] = $request->file('photo')->store('employees/photos', 'public');
        }

        $employee->update($employeeData + ['user_id' => $user?->id ?? $employee->user_id]);

        return redirect()
            ->route('master.employees.index')
            ->with('success', __('Karyawan berhasil diperbarui.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        if ($employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
        }

        $user = $employee->user;

        $employee->delete();

        if ($user) {
            $user->delete();
        }

        return redirect()
            ->route('master.employees.index')
            ->with('success', __('Karyawan berhasil dihapus.'));
    }

    /**
     * @return array<string, Collection<int, mixed>>
     */
    private function formOptions(): array
    {
        return [
            'divisions' => Division::orderBy('code')->get(),
            'departments' => Department::with('division')->orderBy('code')->get(),
            'subDepartments' => SubDepartment::with('department')->orderBy('code')->get(),
            'positions' => Position::orderBy('code')->get(),
            'shifts' => Shift::orderBy('code')->get(),
            'roles' => Role::orderBy('id')->get(),
            'managers' => Employee::where('is_active', true)
                ->orderBy('full_name')
                ->get(['id', 'nik', 'full_name', 'position_id'])
                ->load('position'),
        ];
    }
}
