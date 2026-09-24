<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShiftRequest;
use App\Http\Requests\UpdateShiftRequest;
use App\Models\Shift;

class ShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('master.shifts.index', [
            'shifts' => Shift::query()
                ->withCount('employees')
                ->orderBy('code')
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.shifts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreShiftRequest $request)
    {
        Shift::create($request->validated());

        return redirect()
            ->route('master.shifts.index')
            ->with('success', __('Shift berhasil ditambahkan.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Shift $shift)
    {
        return redirect()->route('master.shifts.edit', $shift);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shift $shift)
    {
        return view('master.shifts.edit', compact('shift'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShiftRequest $request, Shift $shift)
    {
        $shift->update($request->validated());

        return redirect()
            ->route('master.shifts.index')
            ->with('success', __('Shift berhasil diperbarui.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()
            ->route('master.shifts.index')
            ->with('success', __('Shift berhasil dihapus.'));
    }
}
