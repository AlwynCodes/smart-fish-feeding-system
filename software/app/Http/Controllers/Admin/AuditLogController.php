<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')
            ->latest();

        // Search by description, action, module, or user.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by module.
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter by action.
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by date.
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $logs = $query->paginate(15)->withQueryString();

        $modules = AuditLog::select('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $actions = AuditLog::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $totalLogs = AuditLog::count();

        $todayLogs = AuditLog::whereDate(
            'created_at',
            today()
        )->count();

        return view('admin.audit-logs.index', compact(
            'logs',
            'modules',
            'actions',
            'totalLogs',
            'todayLogs'
        ));
    }
}
