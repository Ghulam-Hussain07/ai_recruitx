<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyJob;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class JobController extends Controller
{
    // Show job details
    public function show(CompanyJob $job)
    {
        return view('jobs.show', compact('job'));
    }

    // Apply for a job
    public function apply(Request $request, $jobId)
    {
           //  Get job details
            $job = CompanyJob::findOrFail($jobId);
            // Step 1: Stop applying after job last date
            if($job->last_date && \Carbon\Carbon::now()->isAfter(\Carbon\Carbon::parse($job->last_date)->endOfDay())) {
            return back()->with('error', 'The last date to apply for this job has passed.');
        }
            //  Step 2: Validate form input if($job->last_date && \Carbon\Carbon::now()->isAfter(\Carbon\Carbon::parse($job->last_date)->endOfDay())) 
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'date_of_birth' => 'required|date|before:today',
            'resume' => 'required|mimes:pdf,doc,docx|max:4096',
        ]);

            //  Step 3: Calculate applicant age
            $dob = Carbon::parse($request->date_of_birth);
            $age = $dob->age;

            //  Step 4: Check against job's min and max age
           if (($job->min_age && $age < $job->min_age) || ($job->max_age && $age > $job->max_age)) {
            $min = $job->min_age ?? 'N/A';
            $max = $job->max_age ?? 'N/A';
            return back()->with('error', "You are not eligible for this job. Age must be between {$min} and {$max} years. Your age is {$age}.");
           }
        //  Step 5: Continue resume storage
        ini_set('max_execution_time', 300); // allow long processing

        $job = CompanyJob::findOrFail($jobId);
        $companyId = $job->company_id ?? 0;

        $dateFolder = now()->format('Y-m-d');
        $storageFolder = storage_path("app/private/resumes/company_{$companyId}/job_{$jobId}/{$dateFolder}");
        if (!file_exists($storageFolder)) mkdir($storageFolder, 0777, true);

        $resumeFile = $request->file('resume');
        $fileName = uniqid() . '_' . $resumeFile->getClientOriginalName();
        $resumeFile->move($storageFolder, $fileName);

        $resumeFullPath = $storageFolder . DIRECTORY_SEPARATOR . $fileName;
        $resumePath = "private/resumes/company_{$companyId}/job_{$jobId}/{$dateFolder}/{$fileName}";

        //  Step 6: Save application record
        $application = JobApplication::create([
            'job_id' => $job->id,
            'name' => $request->name,
            'email' => $request->email,
            'resume_path' => $resumePath,
            'status' => 'processing',
             // Optional: store DOB and age if you have columns for them
            // 'dob' => $request->date_of_birth,
            // 'age' => $age,
        ]);

        // Prepare Python input
        $pythonInput = [
            "application_id" => $application->id,
            "company_id" => $companyId,
            "job_id" => $job->id,
            "file_path" => $resumeFullPath,
            "required_skills" => array_map('trim', explode(',', $job->required_skills ?? '')),
        ];

        $encodedInput = base64_encode(json_encode($pythonInput, JSON_UNESCAPED_SLASHES));
        $python = env('PYTHON_PATH', 'python');
        $script = base_path('scripts/resume_method2.py');
        $command = "\"$python\" \"$script\" \"$encodedInput\" 2>&1";

        Log::info("Running Python command: " . $command);
        $output = shell_exec($command);

        // Save raw output
        $debugLogPath = storage_path('logs/python_debug.log');
        file_put_contents($debugLogPath, "\n\n[" . now() . "] Application ID: {$application->id}\n" . $output, FILE_APPEND);

        //  Extract the JSON block from the Python output (ignore logs around it)
        $jsonStart = strpos($output, '{');
        $jsonEnd = strrpos($output, '}');

        if ($jsonStart !== false && $jsonEnd !== false) {
            $jsonString = substr($output, $jsonStart, $jsonEnd - $jsonStart + 1);
            $result = json_decode($jsonString, true);

            if (json_last_error() === JSON_ERROR_NONE && empty($result['error'])) {
                $reportPath = $result['report_path'] ?? null;
                $matchScore = $result['match_score'] ?? null;

                $relativePath = $reportPath
                    ? str_replace('E:/Xampp/htdocs/ai_recruitx/storage/app/', '', str_replace('\\', '/', $reportPath))
                    : null;

                $application->update([
                    'report_path' => $relativePath,
                    'matching_score' => $matchScore,
                    'status' => 'processed',
                ]);

                Log::info(" Application #{$application->id} updated successfully with report and score.");
            } else {
                Log::error(" Failed to decode JSON for Application {$application->id}: " . json_last_error_msg());
            }
        } else {
            Log::error(" No valid JSON found in Python output for Application {$application->id}");
        }

        return back()->with('success', 'Application submitted successfully! Resume analysis completed.');
    }

public function applications($companyId, $jobId)
    {
    $job = CompanyJob::findOrFail($jobId);
    $applications = JobApplication::where('job_id', $jobId)
        ->orderBy('matching_score', 'desc') 
        ->orderBy('created_at', 'desc')
        ->paginate(10); //  Pagination: 10 per page

    return view('jobs.applications', compact('job', 'applications'));
    }
 }

