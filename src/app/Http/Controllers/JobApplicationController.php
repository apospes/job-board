<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Job;

class JobApplicationController extends Controller
{
    use AuthorizesRequests;
    public function create(Job $job)
    {
        $this->authorize('apply', $job);
        return view('job_application.create', ['job' => $job]);
    }

    public function store(Job $job, Request $request)
    {
        $this->authorize('apply', $job);
        $job->jobApplications()->create([
            'user_id' => $request->user()->id,
            ...$request->validate([
                'expected_salary' => 'required|min:1|max:1000000',
            ])
        ]);

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job application created successfully.');
    }

    public function destroy(string $id)
    {
        //
    }
}
