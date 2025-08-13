<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity log.
     */
    public function index(Request $request)
    {
        Gate::authorize('view activity log');
        $query = Activity::query();
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('description', 'like', '%' . $searchTerm . '%')
                    ->orWhere('subject_type', 'like', '%' . $searchTerm . '%')
                    ->orWhere('log_name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('event', 'like', '%' . $searchTerm . '%');
            });
        }
        if ($request->has('log_name') && !empty($request->log_name) && $request->log_name !== 'all') {
            $query->where('log_name', $request->log_name);
        }
        if ($request->has('causer_id') && !empty($request->causer_id) && $request->causer_id !== 'all') {
            $query->where('causer_id', $request->causer_id);
        }
        $activityLogs = $query->with('causer')
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $logNames = Activity::select('log_name')->distinct()->pluck('log_name')->toArray();
        $usersForFilter = User::select('id', 'name')->get();
        return view('activity_log.index', compact('activityLogs', 'logNames', 'usersForFilter'));
    }
    /**
     * Display the details of a specific activity log entry.
     */
    public function show(Activity $activity)
    {
        Gate::authorize('view activity log');
        $activity->load('causer');
        return view('activity_log.show', compact('activity'));
    }
}
