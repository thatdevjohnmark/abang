<?php

namespace App\Traits;

use App\Models\AdminLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

trait AuditLogging
{
    /**
     * Log admin action to both Spatie Activity Log and Admin Logs table
     */
    protected function logAdminAction($action, $targetTable, $targetId, $description, $properties = [])
    {
        // Log to Admin Logs table
        AdminLog::create([
            'admin_id' => Auth::id(),
            'action' => $action,
            'target_table' => $targetTable,
            'target_id' => $targetId,
            'description' => $description
        ]);

        // Log to Spatie Activity Log if we have a subject
        if ($targetId && $targetTable) {
            $modelClass = $this->getModelClass($targetTable);
            if ($modelClass) {
                $subject = $modelClass::find($targetId);
                if ($subject) {
                    activity()
                        ->performedOn($subject)
                        ->causedBy(Auth::user())
                        ->withProperties(array_merge($properties, [
                            'ip_address' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                            'action' => $action,
                            'target_table' => $targetTable
                        ]))
                        ->log($description);
                }
            }
        }
    }

    /**
     * Log model changes with detailed tracking
     */
    protected function logModelChanges($model, $action, $originalData = null, $changes = [])
    {
        $modelClass = class_basename($model);
        $tableName = $model->getTable();
        
        $description = ucfirst($modelClass) . " {$action}";
        if ($model->name ?? $model->title ?? $model->email) {
            $identifier = $model->name ?? $model->title ?? $model->email;
            $description .= " - {$identifier}";
        }

        // Log to Admin Logs table
        AdminLog::create([
            'admin_id' => Auth::id(),
            'action' => $action . '_' . strtolower($modelClass),
            'target_table' => $tableName,
            'target_id' => $model->id,
            'description' => $description
        ]);

        // Log to Spatie Activity Log
        activity()
            ->performedOn($model)
            ->causedBy(Auth::user())
            ->withProperties([
                'action' => $action,
                'original_data' => $originalData,
                'changes' => $changes,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'model_class' => $modelClass,
                'table_name' => $tableName
            ])
            ->log($description);
    }

    /**
     * Get model class from table name
     */
    private function getModelClass($tableName)
    {
        $modelMap = [
            'users' => \App\Models\User::class,
            'driver_vehicles' => \App\Models\DriverVehicle::class,
            'routes' => \App\Models\Route::class,
            'locations' => \App\Models\Location::class,
            'reservations' => \App\Models\Reservation::class,
            'admin_reports' => \App\Models\AdminReport::class,
        ];

        return $modelMap[$tableName] ?? null;
    }

    /**
     * Log system events
     */
    protected function logSystemEvent($event, $description, $properties = [])
    {
        AdminLog::create([
            'admin_id' => Auth::id(),
            'action' => 'system_' . $event,
            'target_table' => 'system',
            'target_id' => null,
            'description' => $description
        ]);

        activity()
            ->causedBy(Auth::user())
            ->withProperties(array_merge($properties, [
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'event_type' => $event
            ]))
            ->log($description);
    }
}
