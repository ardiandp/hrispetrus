<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Models\Position;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('master.positions.index', [
            'positions' => Position::query()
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
        return view('master.positions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePositionRequest $request)
    {
        Position::create($request->validated());

        return redirect()
            ->route('master.positions.index')
            ->with('success', __('Jabatan berhasil ditambahkan.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        return redirect()->route('master.positions.edit', $position);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        return view('master.positions.edit', compact('position'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePositionRequest $request, Position $position)
    {
        $position->update($request->validated());

        return redirect()
            ->route('master.positions.index')
            ->with('success', __('Jabatan berhasil diperbarui.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Position $position)
    {
        $position->delete();

        return redirect()
            ->route('master.positions.index')
            ->with('success', __('Jabatan berhasil dihapus.'));
    }
}
