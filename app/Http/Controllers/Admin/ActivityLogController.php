<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContentRevision;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ActivityLogController extends Controller
{
    public function index(Request $request): Response
    {
        $logsQuery = AuditLog::with('admin')->latest('id');

        if ($request->filled('action')) {
            $logsQuery->where('action', $request->action);
        }

        if ($request->filled('model_type')) {
            $logsQuery->where('model_type', $request->model_type);
        }

        $logs = $logsQuery->paginate(20)->withQueryString();
        $revisions = ContentRevision::with('admin')->latest('id')->take(25)->get();

        return Inertia::render('ActivityLogs/Index', [
            'logs' => $logs,
            'revisions' => $revisions,
            'filters' => $request->only(['action', 'model_type']),
        ]);
    }
}
