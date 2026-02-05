<?php

namespace App\Jobs;

use App\Models\Resume;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;  // <-- ADD THIS IMPORT


// job for jobs
class ProcessResumes implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Resume $resume) {}

    

    public function handle()
{
    $this->resume->update(['status' => 'processing']);
    
    try {
        // 1. Hardcoded paths
        $pythonPath = '"C:\Users\AFTAB\AppData\Local\Programs\Python\Python310\python.exe"';
        
        // 2. Get resume files with existence check
        $resumeFiles = $this->resume->files->map(function($file) {
            $path = storage_path('app/private/' . $file->path);
            if (!file_exists($path)) {
                throw new \Exception("File not found: " . $path);
            }
            return $path;
        })->toArray();

        // 3. Prepare output
        $outputFile = storage_path('app/private/reports/report_' . $this->resume->id . '.txt');
        if (!file_exists(dirname($outputFile))) {
            mkdir(dirname($outputFile), 0755, true);
        }

        // 4. Prepare Base64 encoded data
        $inputData = [
            'skills' => $this->resume->skills,
            'min_experience' => $this->resume->min_experience,
            'education_level' => $this->resume->education_level,
            'education_field' => $this->resume->education_field,
            'job_title' => $this->resume->job_title
        ];

        $inputJson = base64_encode(json_encode($inputData));
        $fileListJson = base64_encode(json_encode($resumeFiles));

        // 5. Build and log command
        $command = sprintf(
            '%s "%s" %s %s "%s"',
            $pythonPath,
            base_path('scripts/resume_extractor.py'),
            escapeshellarg($inputJson),
            escapeshellarg($fileListJson),
            $outputFile
        );
        Log::info("Executing: " . $command);

        // 6. Execute
        exec($command, $output, $returnCode);
        
        // 7. Handle results
        $this->resume->update([
            'status' => $returnCode === 0 ? 'completed' : 'failed',
            'report_path' => $returnCode === 0 ? 'private/reports/report_' . $this->resume->id . '.txt' : null,
            'processing_log' => $returnCode !== 0 ? implode("\n", $output) : null
        ]);

    } catch (\Exception $e) {
        Log::error($e->getMessage());
        $this->resume->update([
            'status' => 'failed',
            'processing_log' => $e->getMessage()
        ]);
        $this->fail($e);
    }
}
}