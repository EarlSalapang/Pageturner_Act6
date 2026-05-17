<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::with(['user', 'auditable'])
            ->latest();

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by model type
        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
        }

        // Filter by event type
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $audits = $query->paginate(20);

        // Get filter options
        $users = \App\Models\User::select('id', 'name')->get();
        $modelTypes = Audit::distinct()->pluck('auditable_type');
        $eventTypes = Audit::distinct()->pluck('event');

        return view('admin.audits.index', compact('audits', 'users', 'modelTypes', 'eventTypes'));
    }

    public function show(Audit $audit)
    {
        $audit->load(['user', 'auditable']);
        
        return view('admin.audits.show', compact('audit'));
    }

    public function export(Request $request)
    {
        // Similar filters as index
        $query = Audit::with(['user', 'auditable'])->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $audits = $query->get();

        // Generate CSV
        $csv = "ID,User,Event,Model,Date,Old Values,New Values\n";
        
        foreach ($audits as $audit) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $audit->id,
                $audit->user ? $audit->user->name : 'System',
                $audit->event,
                class_basename($audit->auditable_type),
                $audit->created_at->format('Y-m-d H:i:s'),
                json_encode($audit->old_values),
                json_encode($audit->new_values)
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="audit_log_' . now()->format('Y-m-d_His') . '.csv"',
        ]);
    }
}