<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recentActivity = ActivityLog::with('user')
            ->where('user_id', $user->id)
            ->latest()
            ->take(15)
            ->get();

        return view('admin.profile.index', compact('user', 'recentActivity'));
    }

    /**
     * Update the authenticated admin's own name/email.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $oldValues = ['name' => $user->name, 'email' => $user->email];

        $user->fill($data);
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'event' => 'profile_updated',
            'description' => 'Profile details updated',
            'method' => 'POST',
            'url' => route('admin.profile.update'),
            'ip_address' => substr((string) $request->ip(), 0, 45),
            'user_agent' => $request->userAgent() ? substr($request->userAgent(), 0, 512) : null,
            'old_values' => $oldValues,
            'new_values' => $data,
        ]);

        return redirect()->route('admin.profile.index')->with('message', 'Profile updated successfully.');
    }

    /**
     * Change the authenticated admin's own password.
     */
    public function password(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => 'required|string',
            'new_password' => ['required', 'string', 'confirmed', Password::defaults()],
        ], [
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'The current password is incorrect.'])
                ->withInput()->withFragment('change-password');
        }

        if (Hash::check($data['new_password'], $user->password)) {
            return redirect()->back()
                ->withErrors(['new_password' => 'The new password must be different from the current password.'])
                ->withInput()->withFragment('change-password');
        }

        $user->password = Hash::make($data['new_password']);
        $user->save();

        Auth::logoutOtherDevices($data['new_password']);

        ActivityLog::create([
            'user_id' => $user->id,
            'event' => 'password_changed',
            'description' => 'Password changed',
            'method' => 'POST',
            'url' => route('admin.profile.password'),
            'ip_address' => substr((string) $request->ip(), 0, 45),
            'user_agent' => $request->userAgent() ? substr($request->userAgent(), 0, 512) : null,
            'old_values' => null,
            'new_values' => null,
        ]);

        return redirect()->route('admin.profile.index')->with('message', 'Password changed successfully.');
    }

    /**
     * Paginated activity/audit log for the authenticated admin.
     */
    public function activity()
    {
        $user = Auth::user();

        $activities = ActivityLog::with('user')
            ->when($user->role != 1, function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when(request('search'), function ($query) {
                $search = request('search');
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                        ->orWhere('event', 'like', "%{$search}%")
                        ->orWhere('url', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.profile.activity', compact('activities'));
    }
}
