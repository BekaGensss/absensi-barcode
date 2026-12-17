<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $aksi = trim((string) $request->input('aksi', ''));

        $logs = ActivityLog::with('user')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('deskripsi', 'like', "%{$search}%")
                        ->orWhere('aksi', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($aksi !== '', fn($q) => $q->where('aksi', $aksi))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $aksiList = ActivityLog::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi');

        return view('log-aktivitas.index', compact('logs', 'aksiList', 'search', 'aksi'));
    }
}
