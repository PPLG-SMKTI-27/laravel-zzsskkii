<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TeacherController extends Controller
{
    /**
     * Display teacher page with activity logs.
     */
    public function index(): View
    {
        $logPath = storage_path('logs/activity.log');

        if (! File::exists($logPath)) {
            $logPath = storage_path('logs/laravel.log');
        }

        $activityLogs = [];

        if (File::exists($logPath)) {
            $lines = file($logPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            $recentLines = array_slice($lines, -400);

            $activityLogs = array_values(array_filter(
                $recentLines,
                static fn (string $line): bool => str_contains($line, 'Ini adalah halaman guru')
            ));

            $activityLogs = array_slice($activityLogs, -50);
            $activityLogs = array_reverse($activityLogs);

            // Remove ANSI escape chars and trim so logs render cleanly in browser.
            $activityLogs = array_map(static function (string $line): string {
                $cleanLine = preg_replace('/\e\[[\d;]*[A-Za-z]/', '', $line) ?? $line;

                return trim($cleanLine);
            }, $activityLogs);
        }

        return view('teacher.index', [
            'activityLogs' => $activityLogs,
        ]);
    }
}
