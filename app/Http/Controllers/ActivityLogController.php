<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with(['causer', 'subject'])
            ->orderBy('created_at', 'desc');

        // Filter by log name
        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }

        // Filter by causer (user who performed the action)
        if ($request->filled('causer_id')) {
            $query->where('causer_id', $request->causer_id);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by action type
        if ($request->filled('action')) {
            $query->where('description', 'like', '%' . $request->action . '%');
        }

        $activities = $query->paginate(20);

        // Get unique log names for filter dropdown
        $logNames = Activity::distinct()->pluck('log_name')->filter()->sort();

        // Get users who have performed actions for filter dropdown
        $causers = Activity::with('causer')
            ->whereNotNull('causer_id')
            ->get()
            ->pluck('causer')
            ->filter()
            ->unique('id')
            ->sortBy('name');

        return view('superadmin.system monitoring.activity logs.index', compact('activities', 'logNames', 'causers'));
    }

    public function show(Activity $activity)
    {
        $activity->load(['causer', 'subject']);
        return view('superadmin.system monitoring.activity logs.show', compact('activity'));
    }

    public function adminLogs(Request $request)
    {
        $query = DB::table('admin_logs')
            ->join('users', 'admin_logs.admin_id', '=', 'users.id')
            ->select('admin_logs.*', 'users.name as admin_name', 'users.email as admin_email')
            ->orderBy('admin_logs.created_at', 'desc');

        // Filter by admin
        if ($request->filled('admin_id')) {
            $query->where('admin_logs.admin_id', $request->admin_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('admin_logs.action', 'like', '%' . $request->action . '%');
        }

        // Filter by target table
        if ($request->filled('target_table')) {
            $query->where('admin_logs.target_table', $request->target_table);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('admin_logs.created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('admin_logs.created_at', '<=', $request->end_date);
        }

        $adminLogs = $query->paginate(20);

        // Get unique actions for filter dropdown
        $actions = DB::table('admin_logs')->distinct()->pluck('action')->filter()->sort();

        // Get unique target tables for filter dropdown
        $targetTables = DB::table('admin_logs')->distinct()->pluck('target_table')->filter()->sort();

        // Get admins who have performed actions for filter dropdown
        $admins = DB::table('admin_logs')
            ->join('users', 'admin_logs.admin_id', '=', 'users.id')
            ->select('users.id', 'users.name', 'users.email')
            ->distinct()
            ->orderBy('users.name')
            ->get();

        return view('superadmin.system monitoring.activity logs.admin-logs', compact('adminLogs', 'actions', 'targetTables', 'admins'));
    }

    public function export(Request $request)
    {
        $query = Activity::with(['causer', 'subject'])
            ->orderBy('created_at', 'desc');

        // Apply same filters as index
        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }
        if ($request->filled('causer_id')) {
            $query->where('causer_id', $request->causer_id);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('action')) {
            $query->where('description', 'like', '%' . $request->action . '%');
        }

        $activities = $query->get();
        $exportType = $request->get('export_type', 'pdf');

        if ($exportType === 'csv') {
            return $this->exportToCsv($activities);
        }

        return $this->exportToPdf($activities, $request);
    }

    public function exportAdminLogs(Request $request)
    {
        $query = DB::table('admin_logs')
            ->join('users', 'admin_logs.admin_id', '=', 'users.id')
            ->select('admin_logs.*', 'users.name as admin_name', 'users.email as admin_email')
            ->orderBy('admin_logs.created_at', 'desc');

        // Apply same filters as adminLogs method
        if ($request->filled('admin_id')) {
            $query->where('admin_logs.admin_id', $request->admin_id);
        }
        if ($request->filled('action')) {
            $query->where('admin_logs.action', 'like', '%' . $request->action . '%');
        }
        if ($request->filled('target_table')) {
            $query->where('admin_logs.target_table', $request->target_table);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('admin_logs.created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('admin_logs.created_at', '<=', $request->end_date);
        }

        $adminLogs = $query->get();
        $exportType = $request->get('export_type', 'pdf');

        if ($exportType === 'csv') {
            return $this->exportAdminLogsToCsv($adminLogs);
        }

        return $this->exportAdminLogsToPdf($adminLogs, $request);
    }

    private function exportToPdf($activities, $request)
    {
        $pdf = Pdf::loadView('superadmin.system monitoring.activity logs.export-pdf', [
            'activities' => $activities,
            'filters' => $request->all(),
            'exportDate' => now()
        ]);
        
        $pdf->setPaper('A4', 'landscape');
        $filename = 'audit_trail_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }

    private function exportToCsv($activities)
    {
        $filename = 'audit_trail_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($activities) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'ID', 'Description', 'User', 'User Email', 'Subject Type', 'Subject ID', 
                'Log Type', 'Properties', 'Created At'
            ]);

            // CSV Data
            foreach ($activities as $activity) {
                fputcsv($file, [
                    $activity->id,
                    $activity->description,
                    $activity->causer ? $activity->causer->name : 'System',
                    $activity->causer ? $activity->causer->email : '',
                    $activity->subject_type,
                    $activity->subject_id,
                    $activity->log_name ?? 'default',
                    json_encode($activity->properties),
                    $activity->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportAdminLogsToPdf($adminLogs, $request)
    {
        $pdf = Pdf::loadView('superadmin.system monitoring.activity logs.export-admin-pdf', [
            'adminLogs' => $adminLogs,
            'filters' => $request->all(),
            'exportDate' => now()
        ]);
        
        $pdf->setPaper('A4', 'landscape');
        $filename = 'admin_audit_trail_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }

    private function exportAdminLogsToCsv($adminLogs)
    {
        $filename = 'admin_audit_trail_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($adminLogs) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'ID', 'Admin Name', 'Admin Email', 'Action', 'Target Table', 
                'Target ID', 'Description', 'Created At'
            ]);

            // CSV Data
            foreach ($adminLogs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->admin_name,
                    $log->admin_email,
                    $log->action,
                    $log->target_table,
                    $log->target_id,
                    $log->description,
                    \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}