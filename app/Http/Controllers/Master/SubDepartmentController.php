<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubDepartmentRequest;
use App\Http\Requests\UpdateSubDepartmentRequest;
use App\Models\Department;
use App\Models\SubDepartment;

class SubDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('master.sub-departments.index', [
            'subDepartments' => SubDepartment::query()
                ->with(['department.division'])
                ->withCount('employees')
                ->orderBy('department_id')
                ->orderBy('code')
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.sub-departments.create', [
            'departments' => Department::with('division')->orderBy('code')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSubDepartmentRequest $request)
    {
        SubDepartment::create($request->validated());

        return redirect()
            ->route('master.sub-departments.index')
            ->with('success', __('Sub-departemen berhasil ditambahkan.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(SubDepartment $subDepartment)
    {
        return redirect()->route('master.sub-departments.edit', $subDepartment);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SubDepartment $subDepartment)
    {
        return view('master.sub-departments.edit', [
            'subDepartment' => $subDepartment,
            'departments' => Department::with('division')->orderBy('code')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSubDepartmentRequest $request, SubDepartment $subDepartment)
    {
        $subDepartment->update($request->validated());

        return redirect()
            ->route('master.sub-departments.index')
            ->with('success', __('Sub-departemen berhasil diperbarui.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubDepartment $subDepartment)
    {
        $subDepartment->delete();

        return redirect()
            ->route('master.sub-departments.index')
            ->with('success', __('Sub-departemen berhasil dihapus.'));
    }
}
