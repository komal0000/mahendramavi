<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use Illuminate\Http\Request;

/**
 * Super-admin (role=1) holiday management. School feature only.
 * Holidays are labels: attendance may still be marked on them.
 */
class HolidayController extends Controller
{
    public function __construct()
    {
        abort_unless(config('app.school') && config('app.attendance', true), 404);
    }

    public function index(Request $request)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'date' => 'required|date_format:Y-m-d',
                'name' => 'required|string|max:255',
            ]);

            Holiday::updateOrCreate(
                ['date' => $data['date']],
                ['name' => $data['name'], 'created_by' => $request->user()->id]
            );

            return redirect()->route('admin.holiday.index')->with('message', "Holiday saved for {$data['date']}.");
        }

        $holidays = Holiday::with('creator')->orderByDesc('date')->paginate(50);

        return view('admin.holiday.index', compact('holidays'));
    }

    public function delete(Holiday $holiday)
    {
        $holiday->delete();

        return redirect()->route('admin.holiday.index')->with('message', 'Holiday deleted.');
    }
}
