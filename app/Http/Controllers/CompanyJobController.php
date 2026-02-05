<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\User;
use Carbon\Carbon; 
use App\Models\CompanyJob;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

class CompanyJobController extends Controller
{

    // Role hierarchy for clarity
private $roleHierarchy = [
    'admin'      => 4,
    'hr_manager' => 3,
    'recruiter'  => 2,
    'member'     => 1,
    'intern'     => 0,
];
// this is old one working fine just commented fro testing 
    // Show company dashboard
    // public function dashboard($companyId)
    // {
    //     $company = Company::with(['users', 'jobs'])->findOrFail($companyId);

    //     return view('company.dashboard', compact('company'));
    // }

    // for testing final this is comented if last one work then delete above two
//     public function dashboard($companyId)
// {
//     $company = Company::with(['jobs', 'users'])->findOrFail($companyId);

//     // 1. Sort jobs
//     $jobs = $company->jobs->sortByDesc(function ($job) {
//         return [
//             $job->interview_start_date == now()->toDateString(), // show today first
//             $job->created_at
//         ];
//     });

//     // 2. Count scheduled interviews
//     $scheduled = $company->jobs->where('interview_start_date', '>=', now()->toDateString())->count();

//     // 3. Top 3 Applicants (combine all applicants sorted by score)
//     $topApplicants = JobApplication::whereIn('job_id', $company->jobs->pluck('id'))
//         ->orderByDesc('matching_score')
//         ->limit(3)
//         ->get();

//     return view('company.dashboard', [
//         'company' => $company,
//         'jobs' => $jobs,
//         'scheduled' => $scheduled,
//         'topApplicants' => $topApplicants
//     ]);
// }

public function dashboard($companyId)
{
    $company = Company::with(['jobs', 'users'])->findOrFail($companyId);

    // // Sort jobs: Today’s interview job first → then newest jobs
    $jobs = $company->jobs->sortByDesc(function ($job) {
        return [
            $job->interview_start_date == now()->toDateString(),
            $job->created_at
        ];
        
    });

   //  new changes 
    // Stats calculation 
// Pending Work = jobs where last date passed but interview not started
$pendingWork = $jobs->filter(function($job){
    return $job->last_date < now()->toDateString() &&
           ($job->interview_start_date === null ||
            $job->interview_start_date > now()->toDateString());
})->count();

// Scheduled Interviews (today or upcoming)
$scheduledInterviews = $jobs->filter(function($job){
    return $job->interview_start_date >= now()->toDateString();
})->count();

// Selected Users (applicants with score >= 70)
$selectedUsers = JobApplication::whereIn('job_id', $jobs->pluck('id'))
    ->where('matching_score', '>=', 70)
    ->count();


    
    // Latest 3 jobs ONLY
    $latestJobs = $jobs->take(3);

    // Prepare top 3 applicants per job
    $jobApplicantData = [];

    foreach ($latestJobs as $job) {
        $jobApplicantData[$job->id] = JobApplication::where('job_id', $job->id)
            ->orderByDesc('matching_score')
            ->take(3)
            ->get();
    }

    

    return view('company.dashboard', [
        'company' => $company,
        'jobs' => $jobs,
        'jobApplicantData' => $jobApplicantData,

        // NEW STATS DATA
        // 'jobPosted' => $jobsPosted,
        'pendingWork' => $pendingWork,
        'scheduledInterviews' => $scheduledInterviews,
        'selectedUsers' => $selectedUsers,
    ]);
              

}

    // public function dashboard($companyId)
    // {
    //     $company = Company::with('users')->findOrFail($companyId);
    //     $jobs = CompanyJob::where('company_id', $companyId)->get();

    //     return view('company.dashboard', compact('company', 'jobs'));
    // }

    //this also chtgpt 1 version but contain errors

//     public function dashboard($companyId)
// {
//     $company = Company::with('users')->findOrFail($companyId);

//     // Fetch jobs with postedByUser + applications
//     $jobs = CompanyJob::with([
//         'postedByUser:id,name',
//         'applications' => function ($q) {
//             $q->orderByDesc('matching_score')
//               ->orderByDesc('created_at');
//         }
//     ])
//     ->where('company_id', $companyId)
//     ->orderByDesc('created_at')
//     ->get();

//     // Count stats
//     $totalJobs = $jobs->count();

//     $today = now()->toDateString();

//     $todayInterviews = CompanyJob::where('company_id', $companyId)
//         ->whereDate('interview_start_date', '<=', $today)
//         ->whereDate('interview_end_date', '>=', $today)
//         ->count();

//     $pendingJobs = CompanyJob::where('company_id', $companyId)
//         ->whereDate('last_date', '>=', $today)
//         ->count();

//     $selectedApplicants = \App\Models\JobApplication::whereIn(
//         'job_id',
//         $jobs->pluck('id')
//     )
//     ->where('status', 'selected_for_interview')
//     ->count();

//     return view('company.dashboard', compact(
//         'company',
//         'jobs',
//         'totalJobs',
//         'todayInterviews',
//         'pendingJobs',
//         'selectedApplicants'
//     ));
// }




    // Show form to add member
    
    public function showAddMember($companyId)
    {
    // load company and its pending invites (optional display)
        $company = Company::with(['invitations' => function($q){ $q->where('status', 'pending'); }])->findOrFail($companyId);

    // don't fetch all users — we'll invite by email instead
        return view('company.add-member', compact('company'));
    }
    // Add member to company
      // Add member
    public function addMember(Request $request, $companyId)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:admin,hr_manager,recruiter,member,intern'
        ]);

        $company = Company::findOrFail($companyId);
        $currentUser = Auth::user();
        $currentRole = $currentUser->companies()->where('company_id', $companyId)->first()->pivot->role;

        // Only admin/hr/recruiter can add
        if (!in_array($currentRole, ['admin', 'hr_manager', 'recruiter'])) {
            return back()->withErrors(['error' => 'You do not have permission to add members.']);
        }

        // Prevent adding equal/higher role
        $hierarchy = $this->roleHierarchy;
        if ($hierarchy[$request->role] >= $hierarchy[$currentRole]) {
            return back()->withErrors(['role' => 'You cannot add members with equal or higher role.']);
        }

        // Prevent duplicates
        if ($company->users()->where('users.id', $request->user_id)->exists()) {
            return back()->withErrors(['user_id' => 'This user is already a member of the company.']);
        }

        $company->users()->attach($request->user_id, ['role' => $request->role]);

        return redirect()->route('company.dashboard', $companyId)
                         ->with('success', 'Member added successfully!');
    }


    // Remove member
    public function removeMember($companyId, $userId)
    {
        $company = Company::findOrFail($companyId);
// Remove member from company
    
        $currentUser = Auth::user();
        $currentRole = $currentUser->companies()->where('company_id', $companyId)->first()->pivot->role;

        $targetUser = $company->users()->where('users.id', $userId)->firstOrFail();
        $targetRole = $targetUser->pivot->role;

        $hierarchy = $this->roleHierarchy;

        // Prevent removing yourself
        if ($currentUser->id === $userId) {
            return back()->withErrors(['error' => 'You cannot remove yourself.']);
        }

        // Prevent removing equal/higher roles
        if ($hierarchy[$targetRole] >= $hierarchy[$currentRole]) {
            return back()->withErrors(['error' => 'You cannot remove this user.']);
        }

        $company->users()->detach($userId);

        return redirect()->route('company.dashboard', $companyId)
                         ->with('success', 'Member removed successfully!');
    }

    // public function removeMember($companyId, $userId)
    // {
    //     $company = Company::findOrFail($companyId);

    //     $company->users()->detach($userId);

    //     return redirect()->route('company.dashboard', $companyId)
    //                      ->with('success', 'Member removed successfully!');
    // }

    // Show form to create job
    public function showCreateJob($companyId)
    {
        $company = Company::findOrFail($companyId);
        return view('company.create-job', compact('company'));
    }

    // Store job
    public function storeJob(Request $request, $companyId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'required_skills' => 'nullable|string', // change from array to string (comma separated input)
            'min_experience' => 'nullable|integer|min:0',
            'education_level' => 'nullable|string',
            'education_field' => 'nullable|string',
            'last_date' => 'nullable|date|after_or_equal:today',
            'min_age' => 'nullable|integer|min:0|max:100',
            'max_age' => 'nullable|integer|min:0|max:100|gte:min_age',

              // Interview scheduler fields
            'interview_start_date' => 'nullable|date',
            'interview_end_date' => 'nullable|date',
            'interview_slots' => 'nullable|string',

            'interview_select_mode' => 'required|string', 
            'interview_top_n' => 'nullable|integer',
            'interview_percentage' => 'nullable|integer|min:1|max:100',

        ]);

        $company = Company::findOrFail($companyId);

        // Convert comma-separated string → array
        $slotsArray = [];
        if ($request->interview_slots) {
        $slotsArray = array_map('trim', explode(',', $request->interview_slots));
    }

        $job = $company->jobs()->create([
            'title' => $request->title,
            'description' => $request->description,
            'required_skills' => $request->required_skills,
            'min_experience' => $request->min_experience,
            'education_level' => $request->education_level,
            'education_field' => $request->education_field,
            'last_date' => $request->last_date,
            'min_age' => $request->min_age,
            'max_age' => $request->max_age,
            'posted_by' => Auth::id(), // or auth()->id() //  track who posted this job

            // FIELDS  for interview 
            'interview_start_date' => $request->interview_start_date,
            'interview_end_date' => $request->interview_end_date,
            // 'interview_slots' => $request->interview_slots,
            // SAVE ARRAY HERE (model casts it)
            'interview_slots' => $slotsArray,

            'interview_select_mode' => $request->interview_select_mode,
            'interview_top_n' => $request->interview_top_n,
            'interview_percentage' => $request->interview_percentage,
        ]);

         return redirect()->route('company.dashboard', $companyId)
        ->with('success', 'Job created successfully! Public link: ' . route('jobs.show', $job->id));
    }
    // Delete job
    public function deleteJob($companyId, $jobId)
    {
        $job = CompanyJob::where('company_id', $companyId)->findOrFail($jobId);
        $job->delete();

        return redirect()->route('company.dashboard', $companyId)
                         ->with('success', 'Job deleted successfully!');
    }

   // View applicants page
public function viewApplications($companyId, $jobId)
{
    $job = CompanyJob::where('company_id', $companyId)->findOrFail($jobId);

    //  Fetch all applications for this job
    $applications = $job->applications()
        ->orderBy('matching_score', 'desc') 
        ->orderBy('created_at', 'desc')
        ->paginate(12);

    //  Auto-update status to "processed" if report + score exist
    foreach ($applications as $app) {
        if ($app->status === 'processing' && $app->report_path && $app->matching_score !== null) {
            $app->status = 'processed';
            $app->save();
        }
    }

    //  Pass both $job and $applications to the view
    return view('company.job-applications', compact('job', 'applications'));
}
// interve selection section
 public function runInterviewSelection($companyId, $jobId)
{
    $job = CompanyJob::where('company_id', $companyId)->findOrFail($jobId);

    // Fetch all applicants with scores
    $applicants = $job->applications()
                       ->whereNotNull('matching_score')
                      ->orderByDesc('matching_score')
                       ->get();

     $mode = $job->interview_select_mode;
     $selected = collect();

     // ---------------------------
     // MODE 1: ALL
     // ---------------------------
     if ($mode === 'all') {
         $selected = $applicants;
     }

     // ---------------------------
     // MODE 2: TOP N
     // ---------------------------
     elseif ($mode === 'top_n') {
         $n = intval($job->interview_top_n ?? 0);
         if ($n > 0) {
             $selected = $applicants->take($n);
         }
     }

     // ---------------------------
     // MODE 3: PERCENTAGE + FALLBACK
     // ---------------------------
     elseif ($mode === 'percentage') {

         $target = intval($job->interview_percentage);

         // 1) Try exact percentage → e.g., >= 90
         $selected = $applicants->filter(fn($a) => $a->matching_score >= $target);

         // 2) If none, fallback ranges: 80–89, 70–79, 60–69…
         $fallbackStart = floor($target / 10) * 10;

         while ($selected->isEmpty() && $fallbackStart >= 0) {
             $rangeMin = $fallbackStart;
             $rangeMax = $fallbackStart + 9;

             $selected = $applicants->filter(function($a) use ($rangeMin, $rangeMax) {
                 return $a->matching_score >= $rangeMin && $a->matching_score <= $rangeMax;
             });

             $fallbackStart -= 10;
         }

         // 3) If STILL empty → choose highest scorer(s)
         if ($selected->isEmpty() && $applicants->count() > 0) {
             $maxScore = $applicants->max('matching_score');
             $selected = $applicants->filter(fn($a) => $a->matching_score == $maxScore);
         }
     }

    // ---------------------------
     // Update selected applicants status
     // ---------------------------
     foreach ($selected as $applicant) {
         $applicant->status = 'selected_for_interview';
         $applicant->save();
     }

     return back()->with('success', 'Interview selection completed successfully.');
}

}
