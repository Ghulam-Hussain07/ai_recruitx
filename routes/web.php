<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyjobController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\FileController;
use App\Models\Invitation;
use App\Mail\CompanyInvitationMail;




// Public Routes (accessible without login)
Route::get('/', [ResumeController::class, 'index'])->name('home');
Route::get('/pricing', [ResumeController::class, 'pricing'])->name('pricing');

// Auth Routes (for guests only)
Route::middleware('guest')->group(function () {
    // Login Routes
    Route::get('/signin', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/signin', [AuthController::class, 'login']);
    
    // Register Routes
    Route::get('/signup', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/signup', [AuthController::class, 'register']);
});

// Protected Routes (require login)
Route::middleware('auth')->group(function () {
    // Resume Features
    Route::post('/upload', [ResumeController::class, 'upload'])->name('resume.upload');
    Route::get('/dashboard', [ResumeController::class, 'dashboard'])->name('dashboard');
    Route::get('/schedular', [ResumeController::class, 'schedular'])->name('schedular');
    
    // Profile Management
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ================= Company Registration =================
    Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company/store', [CompanyController::class, 'store'])->name('company.store');

    // ================= Company Dashboard =================
    Route::get('/company/{companyId}/dashboard', [CompanyjobController::class, 'dashboard'])->name('company.dashboard');

    // // ================= Member Management =================
    // Route::get('/company/{companyId}/add-member', [CompanyjobController::class, 'showAddMember'])->name('company.showAdd_member');
    // Route::post('/company/{companyId}/add-member', [CompanyjobController::class, 'addMember'])->name('company.store_member');
    // Route::delete('/company/{companyId}/remove-member/{userId}', [CompanyjobController::class, 'removeMember'])->name('company.remove_member');

    // // ================= Job Management =================
    // Route::get('/company/{companyId}/create-job', [CompanyjobController::class, 'showCreateJob'])->name('company.create_job');
    // Route::post('/company/{companyId}/store-job', [CompanyjobController::class, 'storeJob'])->name('company.store_job');
    // Route::delete('/company/{companyId}/delete-job/{jobId}', [CompanyjobController::class, 'deleteJob'])->name('company.delete_job');
    
    
    // ================= Member Management =================
    Route::get('/company/{companyId}/add-member', [CompanyjobController::class, 'showAddMember'])->name('company.showAddMember');
    Route::post('/company/{companyId}/add-member', [CompanyjobController::class, 'addMember'])->name('company.addMember');
    
    // NEW: submit invitation (admin types email -> send invite)
    Route::post('/company/{companyId}/invite', [InvitationController::class, 'inviteMember'])
    ->name('company.inviteMember');
    
    Route::delete('/company/{companyId}/remove-member/{userId}', [CompanyjobController::class, 'removeMember'])->name('company.removeMember');
    // ================= Job Management =================
    Route::get('/company/{companyId}/create-job', [CompanyjobController::class, 'showCreateJob'])->name('company.showCreateJob');
    Route::post('/company/{companyId}/store-job', [CompanyjobController::class, 'storeJob'])->name('company.storeJob');
    Route::delete('/company/{companyId}/delete-job/{jobId}', [CompanyjobController::class, 'deleteJob'])->name('company.deleteJob');


});

Route::get('/invite/{token}', [InvitationController::class, 'accept'])->name('invite.accept');

Route::get('/check-python', function() {
    return [
        'raw_path' => env('PYTHON_PATH'),
        'resolved_path' => config('services.python.path'),
        'file_exists' => file_exists(config('services.python.path')) ? '✅ Yes' : '❌ No',
        'command_test' => shell_exec(escapeshellarg(config('services.python.path')) . ' --version')
    ];
});


//test routes for mail temporary until we finalize the setup of gmail smtp or another mailing service like mailtrap

Route::get('/preview-invite', function () {
    // get the latest invitation from your database
    $invitation = Invitation::latest()->first();

    // return the mail directly so it shows in browser
    return new CompanyInvitationMail($invitation);
});

Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply');

//Route for viewing applications
Route::get('/company/{company}/jobs/{job}/applications', 
    [CompanyjobController::class, 'viewApplications'])
    ->name('company.jobs.applications');

//routes for view report modal and downlod report pdf
Route::get('/application/{id}/report', [FileController::class, 'viewReport'])->name('application.report');
Route::get('/application/{id}/report/download', [FileController::class, 'downloadReportPdf'])->name('application.report.download');

// // Only show jobs belonging to the logged-in company
// $jobs = Job::where('company_id', auth()->user()->company_id)->get();

// // When showing applications
// $applications = Application::whereHas('job', function ($query) {
//     $query->where('company_id', auth()->user()->company_id);
// })->get();

Route::get('hero', function () {
    return view('hero');
})->name('hero');
Route::get('hero3', function () {
    return view('hero3');
})->name('hero3');

// for interveiw selection function
Route::post('/company/{companyId}/job/{jobId}/run-selection',
    [CompanyJobController::class, 'runInterviewSelection'])
    ->name('company.runInterviewSelection');
