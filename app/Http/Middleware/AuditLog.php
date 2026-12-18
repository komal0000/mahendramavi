<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditLog
{
    /** @var array<int, string> */
    private const SECRET_KEYS = ['password', 'password_confirmation', 'current_password', 'new_password', '_token', 'token'];

    /**
     * Record mutating authenticated requests (POST/PUT/PATCH/DELETE) in the
     * activity log. File uploads, passwords and CSRF tokens are never stored.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $method = strtoupper($request->getMethod());
        $isMutation = in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true);
        $status = $response->getStatusCode();

        $isSuccess = $status >= 200 && $status < 400;
        $isValidationFailure = $status >= 400 && $status < 500;
        $isExcluded = $request->is(
            'admin/login',
            'admin/email',
            'admin/logout',
            'student/*',
            'api/*'
        );

        if (!$isMutation || $isExcluded || (!$isSuccess && !$isValidationFailure)) {
            return $response;
        }

        if (!Auth::check()) {
            return $response;
        }

        try {
            $values = $this->sanitize($request->all());

            ActivityLog::create([
                'user_id' => Auth::id(),
                'event' => ($isValidationFailure ? 'failed_' : 'accessed_')
                    . strtolower(preg_replace('~[^a-zA-Z0-9]+~', '_', $request->decodedPath()))
                    . '_' . strtolower($method),
                'description' => $method . ' ' . $request->path() . ' (' . $status . ')',
                'method' => $method,
                'url' => $request->fullUrl(),
                'ip_address' => substr((string) $request->ip(), 0, 45),
                'user_agent' => $request->userAgent() ? substr($request->userAgent(), 0, 512) : null,
                'old_values' => null,
                'new_values' => $values === [] ? null : $values,
            ]);
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    /**
     * Remove secrets and uploaded files from the logged payload.
     */
    private function sanitize(array $input): array
    {
        $values = array_diff_key($input, array_flip(self::SECRET_KEYS));
        $values = array_filter($values, function ($key) {
            $key = strtolower((string) $key);

            return !str_contains($key, 'password') && !str_contains($key, 'token');
        }, ARRAY_FILTER_USE_KEY);
        $files = request()->allFiles();

        foreach (array_keys($files) as $key) {
            if (array_key_exists($key, $values)) {
                $values[$key] = '[file upload]';
            }
        }

        // Keep the log bounded.
        $json = json_encode($values);

        if ($json !== false && strlen($json) > 8000) {
            return ['_truncated' => true];
        }

        return $values;
    }
}
