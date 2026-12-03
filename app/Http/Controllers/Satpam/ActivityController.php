<?php

namespace App\Http\Controllers\Satpam;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::query()
            ->with('user')
            ->where(function ($query) use ($request): void {
                $query->where('user_id', $request->user()->id)
                    ->orWhereIn('action', [
                        'item.created',
                        'item.verified_approved',
                        'item.verified_rejected',
                        'item.received',
                        'claim.submitted',
                        'claim.approved',
                        'claim.rejected',
                        'handover.recorded',
                        'handover.confirmed',
                        'handover.disputed',
                    ]);
            })
            ->latest()
            ->paginate(20);

        return view('satpam.activities.index', compact('logs'));
    }
}
