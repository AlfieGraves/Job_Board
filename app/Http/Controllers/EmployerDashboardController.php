<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Support\Facades\Auth;

class EmployerDashboardController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()?->role === 'employer', 403);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $jobs = $user->jobs()->withCount('applications')->latest()->paginate(10);

        return view('employer.index', compact('jobs'));
    }

    public function applications(Job $job)
    {
        abort_unless(Auth::user()?->role === 'employer' && Auth::id() === $job->user_id, 403);
        $applications = $job->applications()->with('user')->latest()->paginate(20);
        return view('employer.applications', compact('job','applications'));
    }
}
