<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobseekerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'jobseeker']);
    }

    public function dashboard()
    {
        $jobs = Job::orderBy('created_at', 'desc')->get();
        return view('jobseeker.dashboard', compact('jobs'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('jobseeker.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('jobseeker.profile')->with('success', 'Profil berhasil diperbarui!');
    }

    public function showApplyForm(Job $job)
    {
        return view('jobseeker.apply', compact('job'));
    }

    public function applyJob(Request $request, Job $job)
    {
        $request->validate([
            'cv' => 'required|file|mimes:pdf|max:5120', // 5MB max
        ]);

        // Check if user already applied
        $existingApplication = Application::where('user_id', Auth::id())
                                        ->where('job_id', $job->id)
                                        ->first();

        if ($existingApplication) {
            return redirect()->back()->with('error', 'Anda sudah melamar pekerjaan ini sebelumnya.');
        }

        // Store CV file
        $cvFile = $request->file('cv');
        $cvFilename = uniqid() . '.' . $cvFile->getClientOriginalExtension();
        $cvFile->storeAs('cvs', $cvFilename, 'public');

        // Create application
        Application::create([
            'user_id' => Auth::id(),
            'job_id' => $job->id,
            'cv_filename' => $cvFilename,
        ]);

        return redirect()->route('jobseeker.dashboard')->with('success', 'Lamaran berhasil dikirim!');
    }
}
