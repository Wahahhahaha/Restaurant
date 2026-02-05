<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class BackupController extends Controller
{
    public function index()
    {
        if (session('roleid') != 8 && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized access');
        }

        $files = [];
        $disk = Storage::disk('local');
        $allFiles = $disk->files('backups');

        foreach ($allFiles as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                $files[] = [
                    'name' => basename($file),
                    'size' => $this->formatSize($disk->size($file)),
                    'date' => date('Y-m-d H:i:s', $disk->lastModified($file)),
                    'path' => $file
                ];
            }
        }

        // Sort by date desc
        usort($files, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

                $sys = DB::table('system')->first();

        echo view('header');
        echo view('menu', compact('sys'));
        echo view('backup', ['backups' => $files]);
    }

    private function formatSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    private function getBinaryPath($binary)
    {
        // Check if defined in env
        // e.g. DB_MYSQLDUMP_PATH="C:\xampp\mysql\bin\mysqldump.exe"
        $envKey = 'DB_' . strtoupper($binary) . '_PATH';
        $envPath = env($envKey);
        if ($envPath && file_exists($envPath)) {
            return '"' . $envPath . '"';
        }

        // Check common Windows paths
        $commonPaths = [
            'C:\xampp\mysql\bin\\',
            'D:\xampp\mysql\bin\\',
            'C:\Program Files\MySQL\MySQL Server 8.0\bin\\',
            'C:\Program Files\MySQL\MySQL Server 5.7\bin\\',
            'C:\laragon\bin\mysql\current\bin\\', 
        ];

        foreach ($commonPaths as $path) {
            if (file_exists($path . $binary . '.exe')) {
                return '"' . $path . $binary . '.exe"';
            }
        }

        // Fallback to system path (assuming it's in PATH)
        return $binary;
    }

    public function create()
    {
        if (session('roleid') != 8 && session('levelid') != 3) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
            // Use Storage facade to get the correct path consistent with 'local' disk (app/private)
            $path = Storage::disk('local')->path('backups/' . $filename);
            
            // Ensure directory exists
            if (!Storage::disk('local')->exists('backups')) {
                Storage::disk('local')->makeDirectory('backups');
            }

            $dbHost = env('DB_HOST', '127.0.0.1');
            $dbUser = env('DB_USERNAME', 'root');
            $dbPass = env('DB_PASSWORD', '');
            $dbName = env('DB_DATABASE', 'resto');

            $mysqldump = $this->getBinaryPath('mysqldump');

            // Construct mysqldump command
            // Note: Assuming mysqldump is in PATH. If not, full path needed.
            // Using --skip-comments to make it cleaner
            $command = sprintf(
                '%s --user=%s --password=%s --host=%s %s > "%s"',
                $mysqldump,
                escapeshellarg($dbUser),
                escapeshellarg($dbPass),
                escapeshellarg($dbHost),
                escapeshellarg($dbName),
                $path
            );
            
            // For Windows/Localhost without password, escapeshellarg might output '' which mysqldump handles.
            // If password is empty, don't pass --password argument or pass empty string?
            // mysqldump -u root -p password database > file
            // if password is empty: mysqldump -u root database > file
            
            if (empty($dbPass)) {
                 $command = sprintf(
                    '%s --user=%s --host=%s %s > "%s"',
                    $mysqldump,
                    escapeshellarg($dbUser),
                    escapeshellarg($dbHost),
                    escapeshellarg($dbName),
                    $path
                );
            }

            // Execute
            $output = null;
            $resultCode = null;
            exec($command, $output, $resultCode);

            if ($resultCode === 0) {
                return redirect()->back()->with('success', 'Backup created successfully: ' . $filename);
            } else {
                Log::error("Backup failed. Command: $command. Result Code: $resultCode");
                return redirect()->back()->with('error', 'Backup failed. Check logs.');
            }

        } catch (\Exception $e) {
            Log::error("Backup exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error creating backup: ' . $e->getMessage());
        }
    }

    public function upload(Request $request)
    {
        if (session('roleid') != 8 && session('levelid') != 3) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $request->validate([
            'backup_file' => 'required|file|mimes:sql,txt'
        ]);

        try {
            $file = $request->file('backup_file');
            $filename = $file->getClientOriginalName();
            
            // Avoid overwriting existing files by prepending timestamp if exists
            if (Storage::exists('backups/' . $filename)) {
                $filename = time() . '_' . $filename;
            }

            $file->storeAs('backups', $filename);

            return redirect()->back()->with('success', 'Backup uploaded successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        if (session('roleid') != 8 && session('levelid') != 3) return redirect()->back();
        
        if (Storage::exists('backups/' . $filename)) {
            return Storage::download('backups/' . $filename);
        }
        return redirect()->back()->with('error', 'File not found.');
    }

    public function delete($filename)
    {
        if (session('roleid') != 8 && session('levelid') != 3) return redirect()->back();

        if (Storage::exists('backups/' . $filename)) {
            Storage::delete('backups/' . $filename);
            return redirect()->back()->with('success', 'Backup deleted.');
        }
        return redirect()->back()->with('error', 'File not found.');
    }

    public function restore($filename)
    {
        if (session('roleid') != 8 && session('levelid') != 3) return redirect()->back();

        if (!Storage::exists('backups/' . $filename)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        try {
            $path = Storage::disk('local')->path('backups/' . $filename);
            
            $dbHost = env('DB_HOST', '127.0.0.1');
            $dbUser = env('DB_USERNAME', 'root');
            $dbPass = env('DB_PASSWORD', '');
            $dbName = env('DB_DATABASE', 'resto');

            $mysql = $this->getBinaryPath('mysql');

            // Restore command
            // mysql -u user -p password database < file
            
            if (empty($dbPass)) {
                $command = sprintf(
                    '%s --user=%s --host=%s %s < "%s"',
                    $mysql,
                    escapeshellarg($dbUser),
                    escapeshellarg($dbHost),
                    escapeshellarg($dbName),
                    $path
                );
            } else {
                 $command = sprintf(
                    '%s --user=%s --password=%s --host=%s %s < "%s"',
                    $mysql,
                    escapeshellarg($dbUser),
                    escapeshellarg($dbPass),
                    escapeshellarg($dbHost),
                    escapeshellarg($dbName),
                    $path
                );
            }

            $output = null;
            $resultCode = null;
            exec($command, $output, $resultCode);

            if ($resultCode === 0) {
                return redirect()->back()->with('success', 'Database restored successfully.');
            } else {
                Log::error("Restore failed. Command: $command. Result Code: $resultCode");
                return redirect()->back()->with('error', 'Restore failed. Check logs.');
            }

        } catch (\Exception $e) {
            Log::error("Restore exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error restoring database: ' . $e->getMessage());
        }
    }
}
