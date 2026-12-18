<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if ($request->getMethod() == "POST") {
            $request->validate([
                'email' => 'email|required',
                'password' => 'required'
            ]);

            if ($secret = config('services.turnstile.secret')) {
                $captchaOk = Http::asForm()
                    ->timeout(10)
                    ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => $secret,
                        'response' => (string) $request->input('cf-turnstile-response'),
                        'remoteip' => $request->ip(),
                    ])
                    ->json('success');

                if (!$captchaOk) {
                    return redirect()->back()
                        ->with('error', 'Captcha verification failed. Please try again.')
                        ->withInput(['email']);
                }
            }

            if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'role' => 1], $request->filled('me'))) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard.index')->with('message', "Login Sucessfull");
            } elseif (config('app.school') && Auth::attempt(['email' => $request->email, 'password' => $request->password, 'role' => 3], $request->filled('me'))) {
                $request->session()->regenerate();
                return redirect()->route('teacher.dashboard')->with('message', "Login Sucessfull");
            } else {
                return redirect()->back()
                    ->with('error', 'Email and password Combination Wrong.')
                    ->withInput(['email']);
            }
        } else {
            return view('admin.auth.login');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('message', 'You have been logged out.');
    }

    public function email(Request $request)
    {
        if (!$request->filled('email')) {
            return response()->json(['status' => 0]);
        }
        $free = 1;
        if ($request->filled('emp_id')) {
            $employee = Employee::select('email')->where('id', $request->emp_id)->first();
            if ($employee && $employee->email == $request->email) {
                $free = 0;
            } else {
                $free = DB::table('users')->where('email', $request->email)->count();
            }
        } else {
            $free = DB::table('users')->where('email', $request->email)->count();
        }
        return response()->json(['status' => $free]);
    }
}
