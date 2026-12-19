<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminActivityLogController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', AdminActivityLog::class);
        $activities = AdminActivityLog::query()->with('user')->latest()->paginate(30);

        return view('admin.activity-logs.index', compact('activities'));
    }
}
