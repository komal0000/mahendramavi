<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\House;
use Illuminate\Http\Request;

class HouseController extends Controller
{
    public function index()
    {
        $houses = House::withCount('students')->orderBy('name')->get();
        return view('admin.house.index', compact('houses'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
            'color' => 'nullable|string|max:20',
            'motto' => 'nullable|string|max:255',
            'captain_name' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'active' => 'nullable|boolean',
        ]);

        House::create([
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'color' => $data['color'] ?: '#3b82f6',
            'motto' => $data['motto'] ?? null,
            'captain_name' => $data['captain_name'] ?? null,
            'description' => $data['description'] ?? null,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('admin.house.index')->with('message', 'House created successfully.');
    }

    public function update(Request $request, House $house)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
            'color' => 'nullable|string|max:20',
            'motto' => 'nullable|string|max:255',
            'captain_name' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'active' => 'nullable|boolean',
        ]);

        $house->update([
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'color' => $data['color'] ?: '#3b82f6',
            'motto' => $data['motto'] ?? null,
            'captain_name' => $data['captain_name'] ?? null,
            'description' => $data['description'] ?? null,
            'active' => $request->has('active') ? $request->boolean('active') : $house->active,
        ]);

        return redirect()->route('admin.house.index')->with('message', 'House updated successfully.');
    }

    public function delete(House $house)
    {
        $house->delete();
        return redirect()->route('admin.house.index')->with('message', 'House deleted.');
    }
}
