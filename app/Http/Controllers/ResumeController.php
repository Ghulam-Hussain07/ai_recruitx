<?php

namespace App\Http\Controllers;


use App\Models\Resume;
use App\Jobs\ProcessResumes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;

//this is new one work with db and python and the below one with switch second

// class ResumeController extends Controller
// {
//     public function index()
//     {
//         return view('index');
//     }

//     public function upload(Request $request)
//     {
//         $validated = $request->validate([
//             'resumes' => 'required|array',
//             'resumes.*' => 'required|file|mimes:pdf,docx|max:1024',
//             'job_title' => 'required|string|max:255',
//             'skills' => 'required|array|min:1', // Changed to array
//             'experience' => 'required|integer|min:0|max:10',
//             'education_level' => 'required|in:high-school,bachelors,masters,phd',
//             'education_field' => 'nullable|string'
//         ]);

//         try {
//             // Create resume record
//             $resume = Resume::create([
//                 'job_title' => $request->job_title,
//                 'skills' => $request->skills,
//                 'min_experience' => $request->experience,
//                 'education_level' => $request->education_level,
//                 'education_field' => $request->education_field,
//                 'user_id' => Auth::id(),
//                 'status' => 'queued'
//             ]);

//             // Store files
//             foreach ($request->file('resumes') as $file) {
//                 $path = $file->store('resumes/' . now()->format('Y-m-d'));
//                 $resume->files()->create([
//                     'path' => $path,
//                     'original_name' => $file->getClientOriginalName()
//                 ]);
//             }

//             // Dispatch background job
//             ProcessResumes::dispatch($resume);

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Resume processing started!',
//                 'redirect' => route('dashboard'),
//                 'resume_id' => $resume->id
//             ]);

//         } catch (\Exception $e) {
//             Log::error('Upload failed: ' . $e->getMessage());
            
//             // Delete partially created data
//             if (isset($resume)) {
//                 $resume->delete();
//             }

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Upload failed: ' . $e->getMessage()
//             ], 500);
//         }
//     }

//     public function checkStatus($id)
//     {
//         $resume = Resume::findOrFail($id);
        
//         return response()->json([
//             'status' => $resume->status,
//             'report_url' => $resume->status === 'completed' 
//                 ? Storage::url($resume->report_path) 
//                 : null
//         ]);
//     }


//     public function schedular()
// {
//     return view('schedular'); // Make sure this view exists
// }
// public function dashboard()
// {
//     return view('dashboard'); // Make sure this view exists
// }
// public function pricing()
// {
//     return view('pricing'); // Make sure this view exists
// }
// }

class ResumeController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function upload(Request $request)
    {
        $validated = $request->validate([
            'resumes' => 'required|array',
            'resumes.*' => 'required|file|mimes:pdf,docx|max:1024',
            'job_title' => 'required|string|max:255',
            'skills' => 'required|array|min:1',
            'experience' => 'required|integer|min:0|max:10',
            'education_level' => 'required|in:high-school,bachelors,masters,phd',
            'education_field' => 'nullable|string'
        ]);

        try {
            // Create resume record
            $resume = Resume::create([
                'job_title' => $request->job_title,
                'skills' => $request->skills,
                'min_experience' => $request->experience,
                'education_level' => $request->education_level,
                'education_field' => $request->education_field,
                'user_id' => Auth::id(),
                'status' => 'queued'
            ]);

            // Store files
            foreach ($request->file('resumes') as $file) {
                $path = $file->store('resumes/' . now()->format('Y-m-d'));
                $resume->files()->create([
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName()
                ]);
            }

            // Smart switch: sync vs queue
            if (env('RECRUITX_PROCESS_MODE', 'queue') === 'sync') {
                // Run immediately (no queue worker needed)
                (new ProcessResumes($resume))->handle();

                return response()->json([
                    'success' => true,
                    'message' => 'Resume processed immediately!',
                    'redirect' => route('dashboard'),
                    'resume_id' => $resume->id
                ]);
            } else {
                // Default: queue in background
                ProcessResumes::dispatch($resume);

                return response()->json([
                    'success' => true,
                    'message' => 'Resume processing started in background!',
                    'redirect' => route('dashboard'),
                    'resume_id' => $resume->id
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Upload failed: ' . $e->getMessage());
            
            // Delete partially created data
            if (isset($resume)) {
                $resume->delete();
            }

            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkStatus($id)
    {
        $resume = Resume::findOrFail($id);
        
        return response()->json([
            'status' => $resume->status,
            'report_url' => $resume->status === 'completed' 
                ? Storage::url($resume->report_path) 
                : null
        ]);
    }

    public function schedular()
    {
        return view('schedular');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function pricing()
    {
        return view('pricing');
    }
}
