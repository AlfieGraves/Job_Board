<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function store(Request $request, Job $job)
    {
        abort_unless(Auth::check() && Auth::user()->role === 'seeker', 403);
        abort_if($job->expires_at->isPast(), 403);

        $data = $request->validate([
            'cover_letter' => ['required','string','min:20','max:5000'],
            'cv'           => ['nullable','file','mimes:pdf','max:2048'],
        ]);

        $path = null;
        if ($request->hasFile('cv')) {
            $path = $request->file('cv')->store('cvs', 'public');  // storage/app/public/cvs
        }

        Application::create([
            'user_id'        => Auth::id(),
            'job_listing_id' => $job->id,
            'cover_letter'   => $data['cover_letter'],
            'cv_file_path'   => $path,
        ]);

        return back()->with('status','Application submitted!');
    }
}
