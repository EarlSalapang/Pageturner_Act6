<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\BackupDestination\BackupDestination;

class BackupController extends Controller
{
    public function index()
    {
        // Get all backups
        $disk = Storage::disk(config('backup.backup.destination.disks')[0]);
        $backups = [];

        if ($disk->exists(config('backup.backup.name'))) {
            $files = $disk->files(config('backup.backup.name'));
            
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) == 'zip') {
                    $backups[] = [
                        'name' => basename($file),
                        'path' => $file,
                        'size' => $this->formatBytes($disk->size($file)),
                        'date' => date('Y-m-d H:i:s', $disk->lastModified($file)),
                        'timestamp' => $disk->lastModified($file),
                    ];
                }
            }

            // Sort by timestamp descending
            usort($backups, function($a, $b) {
                return $b['timestamp'] - $a['timestamp'];
            });
        }

        return view('admin.backups.index', compact('backups'));
    }

    public function create()
    {
        try {
            Artisan::call('backup:run', ['--only-db' => true]);
            
            return back()->with('success', 'Backup created successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function download($fileName)
    {
        $disk = Storage::disk(config('backup.backup.destination.disks')[0]);
        $path = config('backup.backup.name') . '/' . $fileName;

        if ($disk->exists($path)) {
            return $disk->download($path);
        }

        return back()->with('error', 'Backup file not found.');
    }

    public function delete($fileName)
    {
        $disk = Storage::disk(config('backup.backup.destination.disks')[0]);
        $path = config('backup.backup.name') . '/' . $fileName;

        if ($disk->exists($path)) {
            $disk->delete($path);
            return back()->with('success', 'Backup deleted successfully!');
        }

        return back()->with('error', 'Backup file not found.');
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}