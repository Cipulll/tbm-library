<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    /**
     * Direktori backup: storage bila bisa ditulis, selain itu folder sementara
     * (filesystem deployment serverless bersifat read-only kecuali /tmp).
     */
    private function backupDir(): string
    {
        $dir = storage_path('app/backups');
        if (! is_writable(dirname($dir)) && ! is_dir($dir)) {
            $dir = sys_get_temp_dir().'/tbm-backups';
        }
        if (! File::exists($dir)) {
            @File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    public function index()
    {
        $backupDir = $this->backupDir();
        $files = File::exists($backupDir) ? File::files($backupDir) : [];
        $backups = [];
        foreach ($files as $file) {
            $backups[] = [
                'filename' => $file->getFilename(),
                'size' => number_format($file->getSize() / 1024, 2).' KB',
                'created_at' => date('d M Y H:i:s', $file->getMTime()),
                'path' => $file->getPathname(),
            ];
        }

        usort($backups, function ($a, $b) {
            return filemtime($b['path']) - filemtime($a['path']);
        });

        return view('backup.index', compact('backups'));
    }

    public function dbBackup()
    {
        $driver = DB::connection()->getDriverName();
        $backupDir = $this->backupDir();

        if ($driver === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database') ?: database_path('database.sqlite');
            if (! File::exists($dbPath)) {
                return redirect()->route('backup.index')->with('error', 'Database SQLite tidak ditemukan.');
            }
            $filename = 'backup_db_'.date('Ymd_His').'.sqlite';
            File::copy($dbPath, $backupDir.'/'.$filename);
            ActivityLog::log('Backup Database', "Membuat backup database (SQLite): {$filename}");

            return redirect()->route('backup.index')->with('success', "Backup database SQLite {$filename} berhasil dibuat.");
        }

        try {
            $sql = $this->dumpDatabase($driver);
        } catch (\Exception $e) {
            return redirect()->route('backup.index')->with('error', 'Gagal membuat backup: '.$e->getMessage());
        }

        $filename = 'backup_db_'.date('Ymd_His').'.sql';
        File::put($backupDir.'/'.$filename, $sql);
        ActivityLog::log('Backup Database', "Membuat backup database: {$filename}");

        return redirect()->route('backup.index')->with('success', "Backup database {$filename} berhasil dibuat.");
    }

    /**
     * Dump data (INSERT) yang kompatibel dengan PostgreSQL maupun MySQL.
     */
    private function dumpDatabase(string $driver): string
    {
        $pdo = DB::connection()->getPdo();

        if ($driver === 'pgsql') {
            $tables = DB::select("SELECT tablename AS name FROM pg_tables WHERE schemaname = 'public' ORDER BY tablename");
            $quote = fn ($name) => '"'.str_replace('"', '""', $name).'"';
        } else {
            $tables = DB::select('SHOW TABLES');
            $quote = fn ($name) => '`'.str_replace('`', '``', $name).'`';
        }

        $sql = "-- TBM Bale Aksara Database Backup\n";
        $sql .= '-- Generated: '.date('Y-m-d H:i:s')."\n\n";

        $tableNames = [];
        foreach ($tables as $table) {
            $values = array_values((array) $table);
            $tableNames[] = $values[0];
        }

        if ($driver === 'pgsql' && ! empty($tableNames)) {
            $sql .= 'TRUNCATE TABLE '.implode(', ', array_map($quote, $tableNames))." RESTART IDENTITY CASCADE;\n\n";
        }

        foreach ($tableNames as $tableName) {
            $rows = DB::select('SELECT * FROM '.$quote($tableName));
            if (empty($rows)) {
                continue;
            }
            $columns = array_keys((array) $rows[0]);
            $colList = implode(', ', array_map($quote, $columns));
            $rowStrings = [];
            foreach ($rows as $row) {
                $values = [];
                foreach ((array) $row as $val) {
                    $values[] = is_null($val) ? 'NULL' : $pdo->quote((string) $val);
                }
                $rowStrings[] = '('.implode(', ', $values).')';
            }
            $sql .= 'INSERT INTO '.$quote($tableName)." ({$colList}) VALUES\n".implode(",\n", $rowStrings).";\n\n";

            if ($driver === 'pgsql' && in_array('id', $columns)) {
                $sql .= "SELECT setval(pg_get_serial_sequence('{$tableName}', 'id'), COALESCE((SELECT MAX(id) FROM ".$quote($tableName)."), 1));\n\n";
            }
        }

        return $sql;
    }

    public function download($filename)
    {
        $filename = $this->validatedFilename($filename);
        $path = $this->backupDir().'/'.$filename;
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
        $path = $this->backupDir().'/'.$filename;
        if (! File::exists($path)) {
            return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan.');
        }

        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database') ?: database_path('database.sqlite');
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
        $path = $this->backupDir().'/'.$filename;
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
