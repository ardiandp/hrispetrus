<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use App\Models\Division;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('master.departments.index', [
            'departments' => Department::query()
                ->with(['division'])
                ->withCount('subDepartments')
                ->orderBy('division_id')
                ->orderBy('code')
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.departments.create', [
            'divisions' => Division::orderBy('code')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()
            ->route('master.departments.index')
            ->with('success', __('Departemen berhasil ditambahkan.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        return redirect()->route('master.departments.edit', $department);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        return view('master.departments.edit', [
            'department' => $department,
            'divisions' => Division::orderBy('code')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()
            ->route('master.departments.index')
            ->with('success', __('Departemen berhasil diperbarui.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()
            ->route('master.departments.index')
            ->with('success', __('Departemen berhasil dihapus.'));
    }
}
