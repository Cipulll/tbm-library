<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%")
                    ->orWhere('aktivitas', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $logs = $query->latest()->paginate(25)->withQueryString();

        return view('logs.index', compact('logs'));
    }

    public function destroy($id)
    {
        $log = ActivityLog::findOrFail($id);
        $log->delete();

        return redirect()->route('logs.index')->with('success', 'Log aktivitas berhasil dihapus.');
    }

    public function clear()
    {
        // Truncate table to clear all log history
        ActivityLog::truncate();

        // Create initial log entry indicating clearing action
        ActivityLog::log('Hapus Log', 'Membersihkan seluruh data log aktivitas');

        return redirect()->route('logs.index')->with('success', 'Seluruh data log aktivitas berhasil dibersihkan.');
    }
}
