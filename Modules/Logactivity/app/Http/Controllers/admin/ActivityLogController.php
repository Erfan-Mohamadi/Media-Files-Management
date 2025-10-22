<?php

namespace Modules\Logactivity\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Logactivity\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        // Get filter parameters from request
        $causerName = $request->input('causer_name');
        $logName = $request->input('log_name');
        $description = $request->input('description');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // ACTIVITY QUERY WITH FILTERS
        $activities = Activity::with('causer')
            ->when($causerName, function (Builder $query) use ($causerName) {
                $query->whereHas('causer', function ($q) use ($causerName) {
                    $q->where('name', 'like', '%'.$causerName.'%');
                });
            })
            ->when($logName, function (Builder $query) use ($logName) {
                $query->where('log_name', $logName);
            })
            ->when($description, function (Builder $query) use ($description) {
                $query->where('description', 'like', '%'.$description.'%');
            })
            ->when($startDate, function (Builder $query) use ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function (Builder $query) use ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            })
            ->latest()
            ->paginate(30)
            ->appends($request->query());

        // VIEW RENDERING
        return view('logactivity::admin.Logactivity.index', compact('activities')); // Changed Logactivity to logactivity
    }
}
