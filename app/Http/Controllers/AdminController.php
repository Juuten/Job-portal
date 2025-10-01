<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $jobs = Job::orderBy('created_at')->get();
        return view('admin.dashboard', compact('jobs'));
    }

    public function createJob()
    {
        return view('admin.create-job');
    }

    public function storeJob(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'company' => 'required|string|max:100',
            'location' => 'required|string|max:100',
        ]);

        Job::create([
            'title' => $request->title,
            'description' => $request->description,
            'company' => $request->company,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Pekerjaan berhasil ditambahkan!');
    }

    public function editJob(Job $job)
    {
        return view('admin.edit-job', compact('job'));
    }

    public function updateJob(Request $request, Job $job)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'company' => 'required|string|max:100',
            'location' => 'required|string|max:100',
        ]);

        $job->update([
            'title' => $request->title,
            'description' => $request->description,
            'company' => $request->company,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Pekerjaan berhasil diperbarui!');
    }

    public function deleteJob(Job $job)
    {
        return view('admin.delete-job', compact('job'));
    }

    public function destroyJob(Job $job)
    {
        $job->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Pekerjaan berhasil dihapus!');
    }
}
