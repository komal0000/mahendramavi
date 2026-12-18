<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/** Saves the signed-in user's AD/BS calendar choice (school feature). */
class CalendarPreferenceController extends Controller
{
    public function update(Request $request)
    {
        abort_unless(config('app.school'), 404);

        $data = $request->validate([
            'calendar' => 'required|in:ad,bs',
        ]);

        $request->user()->update(['calendar_preference' => $data['calendar']]);

        return response()->json(['status' => true, 'calendar' => $data['calendar']]);
    }
}
