<?php

use App\Models\Setting;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\DB;

$defaults = ["asdf", "asdfs"];
function def($name)
{
    return \App\Data::data[$name];
}

function getIDPath($id)
{
    return implode('/', str_split(sprintf("%09d", $id), 3));
}

/**
 * asset() with an automatic cache-busting version (file modification time).
 * Only local files are versioned; external URLs are returned unchanged.
 */
function vasset($path)
{
    if (preg_match('~^(https?:)?//~i', (string) $path)) {
        return $path;
    }

    $url = asset($path);
    $relative = preg_split('~[?#]~', $path)[0];
    $file = public_path(ltrim($relative, '/'));

    $version = config('app.asset_version')
        ?: (is_file($file) ? filemtime($file) : (config('app.version') ?: '1'));

    return $url . (str_contains($url, '?') ? '&' : '?') . 'v=' . $version;
}

function getSetting($key, $direct = false)
{
    $s = DB::table('settings')->where('key', $key)->select('value')->first();
    return $direct ? ($s != null ? $s->value : null) : ($s != null ? json_decode($s->value) : null);
}

function setSetting($key, $value, $direct = false)
{
    $s = Setting::where('key', $key)->first();
    if ($s == null) {
        $s = new Setting();
        $s->key = $key;
    }
    if ($direct) {
        $s->value = $value ?? '';
    } else {
        $s->value = json_encode($value);
    }
    $s->save();
    return $s;
}

function writeToBladeFile($bladePath, $content)
{
    $filePath = resource_path('views/' . str_replace('.', '/', $bladePath) . '.blade.php');
    $directory = dirname($filePath);
    if (!file_exists($directory)) {
        mkdir($directory, 0777, true);
    }
    if ($content instanceof Renderable) {
        $content = $content->render();
    }
    file_put_contents($filePath, $content);
}
