<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rejects forged / dangerous uploads (e.g. PHP code renamed to .jpg).
 *
 * Checks every uploaded file (recursively, including arrays):
 *  1. no dangerous extension anywhere in the file name (double extensions)
 *  2. final extension must be in the allowlist
 *  3. server-detected MIME (finfo, content based) must fit the extension
 *  4. images must be parseable by getimagesize()
 *  5. no embedded PHP / script payload
 */
class RejectMaliciousUploads
{
    /** SVG is not used by the project's upload forms, so it is not allowed. */
    private const ALLOWED = [
        // images
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'bmp' => ['image/bmp', 'image/x-ms-bmp'],
        'ico' => ['image/x-icon', 'image/vnd.microsoft.icon'],
        // documents (generic types are tolerated because finfo cannot
        // identify every office/empty file; code is still caught by the
        // content scan and by the "text/x-php" style detections)
        'pdf' => ['application/pdf', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        'doc' => ['application/msword', 'application/vnd.ms-office', 'application/x-ole-storage', 'application/CDFV2', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        'xls' => ['application/vnd.ms-excel', 'application/vnd.ms-office', 'application/x-ole-storage', 'application/CDFV2', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        'ppt' => ['application/vnd.ms-powerpoint', 'application/vnd.ms-office', 'application/x-ole-storage', 'application/CDFV2', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        'csv' => ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel', 'application/octet-stream', 'application/x-empty', 'inode/x-empty'],
        // ZIP archives (document vault): contents are never extracted or
        // executed by the app; the controller also verifies with ZipArchive.
        'zip' => ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'],
    ];

    private const IMAGE_EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'ico'];

    /** Binary formats where "<script" / "<?=" can appear by chance. */
    private const BINARY_EXT = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip'];

    private const DANGEROUS = [
        'php', 'php2', 'php3', 'php4', 'php5', 'php6', 'php7', 'php8', 'phps', 'pht', 'phtm', 'phtml', 'phar',
        'shtml', 'shtm', 'stm', 'cgi', 'pl', 'py', 'pyc', 'rb', 'sh', 'bash', 'zsh', 'bat', 'cmd', 'com', 'exe', 'dll',
        'msi', 'scr', 'vbs', 'vbe', 'js', 'jse', 'wsf', 'ps1', 'asp', 'aspx', 'asa', 'cer', 'ashx', 'asmx', 'jsp',
        'jspx', 'jar', 'war', 'cfm', 'htaccess', 'htpasswd', 'ini', 'config', 'svg', 'svgz', 'html', 'htm', 'xhtml',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $files = $request->allFiles();
        if (!empty($files)) {
            $error = $this->inspect($files);
            if ($error !== null) {
                return $this->reject($request, $error);
            }
        }

        return $next($request);
    }

    private function inspect(array $files): ?string
    {
        foreach ($files as $file) {
            if (is_array($file)) {
                if (($e = $this->inspect($file)) !== null) {
                    return $e;
                }
            } elseif ($file instanceof UploadedFile) {
                if (($e = $this->check($file)) !== null) {
                    return $e;
                }
            }
        }

        return null;
    }

    private function check(UploadedFile $file): ?string
    {
        // Failed uploads (size limits etc.) are left to normal validation.
        if (!$file->isValid()) {
            return null;
        }

        $name = $file->getClientOriginalName();
        $label = '"' . e(basename(str_replace("\0", '', $name))) . '"';

        if ($name === '' || str_contains($name, "\0")) {
            return "Invalid file name $label.";
        }

        // 1. dangerous extension in any position (shell.php.jpg, .htaccess ...)
        $parts = array_map('strtolower', explode('.', trim($name)));
        foreach ($parts as $i => $part) {
            $part = trim($part);
            // first segment is the base name, except for dotfiles like ".htaccess"
            if (($i > 0 || $name[0] === '.') && in_array($part, self::DANGEROUS, true)) {
                return "File $label is not allowed (dangerous file type).";
            }
        }

        // 2. allowlist on the final extension
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!isset(self::ALLOWED[$ext])) {
            return "File $label has a type that is not allowed.";
        }

        $path = $file->getRealPath();
        if (!$path || !is_readable($path)) {
            return "File $label could not be read.";
        }

        // 3. real (content based) MIME must match the extension
        $mime = $this->detectMime($path);
        if ($mime === null || !in_array($mime, self::ALLOWED[$ext], true)) {
            return "File $label content does not match its extension.";
        }

        // 4. images must really be images
        if (in_array($ext, self::IMAGE_EXT, true) && @getimagesize($path) === false) {
            return "File $label is not a valid image.";
        }

        // 5. embedded code
        if ($this->containsPayload($path, in_array($ext, self::BINARY_EXT, true))) {
            return "File $label contains disallowed code.";
        }

        return null;
    }

    private function detectMime(string $path): ?string
    {
        if (!class_exists(\finfo::class)) {
            return null;
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);

        return $mime === false ? null : strtolower($mime);
    }

    /** Streams the whole file in chunks (with overlap) looking for code markers. */
    private function containsPayload(string $path, bool $binary): bool
    {
        $needles = $binary ? ['<?php'] : ['<?php', '<?=', '<script'];
        $h = @fopen($path, 'rb');
        if (!$h) {
            return true;
        }
        $overlap = '';
        try {
            while (!feof($h)) {
                $chunk = fread($h, 1048576);
                if ($chunk === false) {
                    return true;
                }
                $buf = strtolower($overlap . $chunk);
                foreach ($needles as $n) {
                    if (str_contains($buf, $n)) {
                        return true;
                    }
                }
                $overlap = substr($buf, -8);
            }
        } finally {
            fclose($h);
        }

        return false;
    }

    private function reject(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => $message,
                'errors' => ['file' => [$message]],
            ], 422);
        }

        return redirect()->back()->withInput($request->except(array_keys($request->allFiles())))
            ->withErrors(['file' => $message]);
    }
}
