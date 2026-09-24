<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDivisionRequest;
use App\Http\Requests\UpdateDivisionRequest;
use App\Models\Division;

class DivisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('master.divisions.index', [
            'divisions' => Division::query()
                ->withCount('departments')
                ->orderBy('code')
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.divisions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDivisionRequest $request)
    {
        Division::create($request->validated());

        return redirect()
            ->route('master.divisions.index')
            ->with('success', __('Divisi berhasil ditambahkan.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Division $division)
    {
        return redirect()->route('master.divisions.edit', $division);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Division $division)
    {
        return view('master.divisions.edit', compact('division'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDivisionRequest $request, Division $division)
    {
        $division->update($request->validated());

        return redirect()
            ->route('master.divisions.index')
            ->with('success', __('Divisi berhasil diperbarui.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Division $division)
    {
        $division->delete();

        return redirect()
            ->route('master.divisions.index')
            ->with('success', __('Divisi berhasil dihapus.'));
    }
}
