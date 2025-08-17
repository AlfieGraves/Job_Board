<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = Job::active()->latest()
            ->filter($request->only('q','location','type','tags'))
            ->paginate(10)->withQueryString();

        return view('jobs.index', compact('jobs'));
    }

    public function show(Job $job)
    {
        if ($job->expires_at->isPast() && (!Auth::check() || Auth::id() !== $job->user_id)) abort(404);
        return view('jobs.show', compact('job'));
    }

    public function create()
    {
        abort_unless(Auth::user()?->role === 'employer', 403);
        return view('jobs.create');
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()?->role === 'employer', 403);

        $data = $request->validate([
            'title'=>'required|string|max:255',
            'company_name'=>'required|string|max:255',
            'location'=>'required|string|max:255',
            'type'=>'required|in:full-time,part-time,contract',
            'description'=>'required|string',
            'salary_range'=>'nullable|string|max:255',
            'tags'=>'nullable|string|max:255',
            'expires_at'=>'required|date|after:today',
        ]);
        $data['user_id'] = Auth::id();

        Job::create($data);
        return redirect()->route('employer.index')->with('status','Job created');
    }

    public function edit(Job $job)
    {
        abort_unless(Auth::user()?->role==='employer' && Auth::id()===$job->user_id, 403);
        return view('jobs.edit', compact('job'));
    }

    public function update(Request $request, Job $job)
    {
        abort_unless(Auth::user()?->role==='employer' && Auth::id()===$job->user_id, 403);

        $data = $request->validate([
            'title'=>'required|string|max:255',
            'company_name'=>'required|string|max:255',
            'location'=>'required|string|max:255',
            'type'=>'required|in:full-time,part-time,contract',
            'description'=>'required|string',
            'salary_range'=>'nullable|string|max:255',
            'tags'=>'nullable|string|max:255',
            'expires_at'=>'required|date',
        ]);

        $job->update($data);
        return redirect()->route('employer.index')->with('status','Job updated');
    }

    public function destroy(Job $job)
    {
        abort_unless(Auth::user()?->role==='employer' && Auth::id()===$job->user_id, 403);
        $job->delete();
        return back()->with('status','Job deleted');
    }
}
