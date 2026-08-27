<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    public function index()
    {
        $backupDir = storage_path('app/backups');
        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $files = File::files($backupDir);
        $backups = [];
        foreach ($files as $file) {
            $backups[] = [
                'filename' => $file->getFilename(),
                'size' => number_format($file->getSize() / 1024, 2).' KB',
                'created_at' => date('d M Y H:i:s', $file->getMTime()),
                'path' => $file->getPathname(),
            ];
        }

        // Sort backups by modification time descending
        usort($backups, function ($a, $b) {
            return filemtime($b['path']) - filemtime($a['path']);
        });

        return view('backup.index', compact('backups'));
    }

    public function dbBackup()
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if (! $dbPath) {
                $dbPath = database_path('database.sqlite');
            }
            if (! File::exists($dbPath)) {
                return redirect()->route('backup.index')->with('error', 'Database SQLite tidak ditemukan.');
            }
            $filename = 'backup_db_'.date('Ymd_His').'.sqlite';
            $backupDir = storage_path('app/backups');
            if (! File::exists($backupDir)) {
                File::makeDirectory($backupDir, 0755, true);
            }
            File::copy($dbPath, $backupDir.'/'.$filename);
            ActivityLog::log('Backup Database', "Membuat backup database (SQLite): {$filename}");

            return redirect()->route('backup.index')->with('success', "Backup database SQLite {$filename} berhasil dibuat.");
        }

        $tables = DB::select('SHOW TABLES');
        if (empty($tables)) {
            return redirect()->route('backup.index')->with('success', 'Backup database berhasil dibuat (tabel kosong).');
        }
        $tablesKey = key((array) $tables[0]);

        $connectionName = DB::getDefaultConnection();
        $dbName = config("database.connections.{$connectionName}.database", 'Database');

        $sql = "-- Database Backup for {$dbName}\n";
        $sql .= '-- Generated: '.date('Y-m-d H:i:s')."\n\n";

        // Turn off foreign key checks during import
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$tablesKey;

            // Structure
            $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
            $createKey = 'Create Table';
            $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sql .= $createTable[0]->$createKey.";\n\n";

            // Data
            $rows = DB::select("SELECT * FROM `{$tableName}`");
            if (count($rows) > 0) {
                $sql .= "INSERT INTO `{$tableName}` VALUES \n";
                $rowStrings = [];
                foreach ($rows as $row) {
                    $values = [];
                    foreach ((array) $row as $val) {
                        if (is_null($val)) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = "'".addslashes($val)."'";
                        }
                    }
                    $rowStrings[] = '('.implode(', ', $values).')';
                }
                $sql .= implode(",\n", $rowStrings).";\n\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'backup_db_'.date('Ymd_His').'.sql';
        $backupDir = storage_path('app/backups');

        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        File::put($backupDir.'/'.$filename, $sql);

        ActivityLog::log('Backup Database', "Membuat backup database: {$filename}");

        return redirect()->route('backup.index')->with('success', "Backup database {$filename} berhasil dibuat.");
    }

    public function download($filename)
    {
        $filename = $this->validatedFilename($filename);
        $path = storage_path('app/backups/'.$filename);
        if (File::exists($path)) {
            return response()->download($path);
        }

        return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan.');
    }

    public function restore(Request $request)
    {
        $request->validate([
            'filename' => ['required', 'string', 'regex:/\Abackup_db_[0-9]{8}_[0-9]{6}\.(?:sqlite|sql)\z/'],
        ]);

        $filename = $this->validatedFilename($request->filename);
        $path = storage_path('app/backups/'.$filename);
        if (! File::exists($path)) {
            return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan.');
        }

        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if (! $dbPath) {
                $dbPath = database_path('database.sqlite');
            }
            try {
                DB::disconnect();
                File::copy($path, $dbPath);
                ActivityLog::log('Restore Database', "Melakukan restore database (SQLite) menggunakan file: {$filename}");

                return redirect()->route('backup.index')->with('success', 'Database SQLite berhasil di-restore.');
            } catch (\Exception $e) {
                return redirect()->route('backup.index')->with('error', 'Gagal me-restore database SQLite: '.$e->getMessage());
            }
        }

        $sql = File::get($path);

        try {
            DB::connection()->getPdo()->exec($sql);
            ActivityLog::log('Restore Database', "Melakukan restore database menggunakan file: {$filename}");

            return redirect()->route('backup.index')->with('success', 'Database berhasil di-restore.');
        } catch (\Exception $e) {
            return redirect()->route('backup.index')->with('error', 'Gagal me-restore database: '.$e->getMessage());
        }
    }

    public function destroy($filename)
    {
        $filename = $this->validatedFilename($filename);
        $path = storage_path('app/backups/'.$filename);
        if (File::exists($path)) {
            File::delete($path);
            ActivityLog::log('Hapus Backup', "Menghapus file backup database: {$filename}");

            return redirect()->route('backup.index')->with('success', 'File backup berhasil dihapus.');
        }

        return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan.');
    }

    private function validatedFilename(string $filename): string
    {
        abort_unless(
            preg_match('/\Abackup_db_[0-9]{8}_[0-9]{6}\.(?:sqlite|sql)\z/', $filename) === 1,
            404
        );

        return $filename;
    }
}
