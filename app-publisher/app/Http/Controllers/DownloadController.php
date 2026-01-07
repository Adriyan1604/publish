<?php

namespace App\Http\Controllers;

use App\Models\MobileApp;
use App\Models\DownloadLog;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function download(Request $request, string $slug)
    {
        $app = MobileApp::where('slug', $slug)->firstOrFail();

        if (!$app->apk_path) {
            abort(404, 'File APK belum tersedia.');
        }

        $filePath = storage_path('app/public/' . $app->apk_path);

        if (!file_exists($filePath)) {
            abort(404, 'File APK tidak ditemukan.');
        }

        // increment counter
        $app->increment('downloads_count');

        // log download
        DownloadLog::create([
            'app_id' => $app->id,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // redirect ke file asli (storage)
        return redirect('/storage/' . $app->apk_path);
    }
}
