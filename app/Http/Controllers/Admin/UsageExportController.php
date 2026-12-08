<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UsageExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $tenantId = $request->user()->tenant_id;

        $rows = DB::table('bookings')
            ->where('bookings.tenant_id', $tenantId)
            ->join('facilities', 'facilities.id', '=', 'bookings.facility_id')
            ->join('buildings', 'buildings.id', '=', 'facilities.building_id')
            ->join('users', 'users.id', '=', 'bookings.user_id')
            ->leftJoin('users as approvers', 'approvers.id', '=', 'bookings.approved_by')
            ->select([
                'bookings.uuid',
                'buildings.name as building_name',
                'facilities.name as facility_name',
                'facilities.type as facility_type',
                'bookings.starts_at',
                'bookings.ends_at',
                'bookings.purpose',
                'bookings.attendees',
                'bookings.status',
                'users.name as user_name',
                'users.role as user_role',
                'approvers.name as approver_name',
            ])
            ->selectSub(
                Booking::query()
                    ->selectRaw('count(*)')
                    ->whereColumn('facility_id', 'bookings.facility_id'),
                'facility_bookings_count'
            )
            ->selectSub(
                Booking::query()
                    ->selectRaw('count(*)')
                    ->whereColumn('user_id', 'bookings.user_id'),
                'user_bookings_count'
            )
            ->orderBy('bookings.starts_at');

        $header = [
            'Reference', 'Building', 'Facility', 'Type', 'Date', 'Start', 'End', 'Hours', 'Facility bookings (all)',
            'Booked by', 'Role', 'Their bookings (all)', 'Purpose', 'Attendees', 'Status', 'Approved by',
        ];

        return response()->stream(function () use ($rows, $header): void {
            $emit = static function (array $row): void {
                echo implode(',', array_map(
                    static fn ($value) => '"'.str_replace('"', '""', (string) $value).'"',
                    $row
                ))."\n";
            };

            $emit($header);

            foreach ($rows->cursor() as $row) {
                $startsAt = strtotime((string) $row->starts_at);
                $endsAt = strtotime((string) $row->ends_at);

                $emit([
                    $row->uuid,
                    $row->building_name,
                    $row->facility_name,
                    $row->facility_type,
                    date('Y-m-d', $startsAt),
                    date('H:i', $startsAt),
                    date('H:i', $endsAt),
                    round(($endsAt - $startsAt) / 3600, 2),
                    $row->facility_bookings_count,
                    $row->user_name,
                    $row->user_role,
                    $row->user_bookings_count,
                    $row->purpose,
                    $row->attendees,
                    $row->status,
                    $row->approver_name,
                ]);
            }
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="usage-'.now()->format('Y-m-d').'.csv"',
        ]);
    }
}