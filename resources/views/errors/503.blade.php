<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>503 — Under Maintenance · {{ config('app.name', 'PUSOE') }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #0f2a43 0%, #16697a 55%, #1db9a6 100%);
            color: #fff; text-align: center; padding: 24px;
        }
        .card {
            max-width: 560px; width: 100%; background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.25); border-radius: 16px;
            padding: 44px 28px; backdrop-filter: blur(6px);
        }
        .code { font-size: 5rem; font-weight: 800; line-height: 1; letter-spacing: 2px; margin: 0 0 10px; }
        h1 { font-size: 1.6rem; margin: 0 0 8px; }
        .np { font-size: 1.15rem; opacity: .9; margin: 0 0 16px; }
        p { opacity: .85; line-height: 1.6; margin: 0 0 22px; }
        .btn {
            display: inline-block; background: #fff; color: #0f2a43; text-decoration: none;
            font-weight: 700; padding: 12px 26px; border-radius: 999px; border: 0; cursor: pointer;
            font-size: 1rem; min-height: 48px;
        }
        .btn:hover { background: #e8f6f3; }
        .note { margin-top: 18px; font-size: .85rem; opacity: .7; }
        @media (max-width: 480px) { .code { font-size: 3.4rem; } h1 { font-size: 1.3rem; } }
    </style>
</head>
<body>
    <div class="card">
        <p class="code">503</p>
        <h1>Under Maintenance</h1>
        <p class="np">मर्मतसम्भार भइरहेको छ</p>
        @php
            $maintenanceMessage = null;
            if (isset($exception) && $exception) {
                $msg = trim((string) $exception->getMessage());
                // Laravel's default down message is generic; only show a custom one.
                if ($msg !== '' && $msg !== 'Service Unavailable' && !str_contains(strtolower($msg), 'maintenance mode') && !str_contains($msg, 'will be back')) {
                    $maintenanceMessage = $msg;
                }
            }
        @endphp
        @if ($maintenanceMessage)
            <p>{{ $maintenanceMessage }}</p>
        @else
            <p>We&rsquo;re sorry for the inconvenience — this site is temporarily unavailable while we perform scheduled maintenance. Please try again shortly.</p>
            <p>यो वेबसाइट मर्मतसम्भारका लागि अस्थायी रूपमा बन्द गरिएको छ। केही समयपछि फेरि प्रयास गर्नुहोस्।</p>
        @endif
        <button class="btn" onclick="window.location.reload()">Try Again · फेरि प्रयास गर्नुहोस्</button>
        <p class="note">{{ config('app.name', 'PUSOE') }} — Thank you for your patience.</p>
    </div>
</body>
</html>
