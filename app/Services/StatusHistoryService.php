<?php

namespace App\Services;

use App\Models\StatusHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class StatusHistoryService
{
    public static function log(
        string $entityType,
        int $entityId,
        string $oldStatus,
        string $newStatus,
        ?array $metadata = null
    ): StatusHistory {
        return StatusHistory::create([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => Auth::id(),
            'metadata' => $metadata,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    public static function logRequest(
        $request,
        string $oldStatus,
        string $newStatus,
        ?array $metadata = null
    ): StatusHistory {
        return self::log('App\\Models\\Request', $request->req_id, $oldStatus, $newStatus, $metadata);
    }

    public static function logApproval(
        $approval,
        string $oldStatus,
        string $newStatus,
        ?array $metadata = null
    ): StatusHistory {
        return self::log('App\\Models\\Approval', $approval->approval_id, $oldStatus, $newStatus, $metadata);
    }

    public static function logProcurement(
        $procurement,
        string $oldStatus,
        string $newStatus,
        ?array $metadata = null
    ): StatusHistory {
        return self::log('App\\Models\\Procurement', $procurement->procurement_id, $oldStatus, $newStatus, $metadata);
    }

    public static function getTimeline(string $entityType, int $entityId): array
    {
        return StatusHistory::forEntity($entityType, $entityId)
            ->with('user:id,name,email')
            ->orderBy('created_at')
            ->get()
            ->map(function ($history) {
                return [
                    'timestamp' => $history->created_at->format('Y-m-d H:i:s'),
                    'transition' => $history->transition,
                    'changed_by' => $history->user?->name ?? 'System',
                    'metadata' => $history->metadata
                ];
            })
            ->toArray();
    }

    public static function getAuditSummary(string $entityType, int $entityId): array
    {
        $histories = StatusHistory::forEntity($entityType, $entityId)
            ->with('user:id,name')
            ->orderBy('created_at')
            ->get();

        if ($histories->isEmpty()) {
            return [];
        }

        return [
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'total_changes' => $histories->count(),
            'first_change' => $histories->first()->created_at->format('Y-m-d H:i:s'),
            'last_change' => $histories->last()->created_at->format('Y-m-d H:i:s'),
            'unique_users' => $histories->pluck('user.name')->unique()->count(),
            'status_flow' => $histories->pluck('new_status')->values(),
        ];
    }

    public static function exportCsv(string $entityType, int $entityId): string
    {
        $histories = StatusHistory::forEntity($entityType, $entityId)
            ->with('user:id,name,email')
            ->orderBy('created_at')
            ->get();

        $csv = "Timestamp,Old Status,New Status,Changed By,IP Address,User Agent\n";

        foreach ($histories as $history) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s"' . "\n",
                $history->created_at->format('Y-m-d H:i:s'),
                $history->old_status,
                $history->new_status,
                $history->user?->name ?? 'System',
                $history->ip_address ?? '',
                str_replace('"', '""', $history->user_agent ?? '')
            );
        }

        return $csv;
    }
}