<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CompanyJob;
use App\Mail\InterviewInviteMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class RunInterviewSelections extends Command
{
    protected $signature = 'jobs:run-interview-selection';
    protected $description = 'Automatically select interview candidates for all jobs whose last_date has passed and emails have not been sent yet.';

    public function handle()
    {
        $today = Carbon::today();

        // Fetch only jobs that need processing
        // $jobs = CompanyJob::whereNotNull('last_date')
        //      ->whereDate('last_date', '<=', $today)  // ENABLE THIS IN PRODUCTION
        //     ->whereNull('selection_sent_at')          // Only unprocessed jobs
        //     ->get();
        $jobs = CompanyJob::whereNull('selection_sent_at')->get();
        $this->info("DEBUG: jobs found = " . $jobs->count());

        if ($jobs->isEmpty()) {
            $this->info('No jobs to process.');
            return 0;
        }

        foreach ($jobs as $job) {

            $this->info("Processing Job #{$job->id} - {$job->title}");

            // Get applicants sorted by score
            $applicants = $job->applications()
                ->whereNotNull('matching_score')
                ->orderByDesc('matching_score')
                ->get();

            $selected = collect();
            $mode = $job->interview_select_mode;

            // =========================
            //     SELECTION LOGIC
            // =========================
            if ($mode === 'all') {

                $selected = $applicants;

            } elseif ($mode === 'top_n') {

                $n = intval($job->interview_top_n ?? 0);
                if ($n > 0) {
                    $selected = $applicants->take($n);
                }

            } elseif ($mode === 'percentage') {

                $target = intval($job->interview_percentage ?? 0);

                // Select applicants whose score >= target
                $selected = $applicants->filter(fn($a) => $a->matching_score >= $target);

                // Fallback logic (10-point ranges)
                $fallbackStart = floor($target / 10) * 10;

                while ($selected->isEmpty() && $fallbackStart >= 0) {
                    $rangeMin = $fallbackStart;
                    $rangeMax = $fallbackStart + 9;

                    $selected = $applicants->filter(function ($a) use ($rangeMin, $rangeMax) {
                        return $a->matching_score >= $rangeMin && $a->matching_score <= $rangeMax;
                    });

                    $fallbackStart -= 10;
                }

                // FINAL fallback → select highest score
                if ($selected->isEmpty() && $applicants->count() > 0) {
                    $maxScore = $applicants->max('matching_score');
                    $selected = $applicants->filter(fn($a) => $a->matching_score == $maxScore);
                }
            }

            // =========================
            //      SEND EMAILS
            // =========================
            foreach ($selected as $applicant) {
                $applicant->status = 'selected_for_interview';
                $applicant->save();

                try {
                    Mail::to($applicant->email)
                        ->send(new InterviewInviteMail($applicant, $job, $job->interview_slots));

                    $this->info("Email sent to {$applicant->email}");
                } catch (\Exception $e) {
                    $this->error("Failed sending to {$applicant->email}: " . $e->getMessage());
                }
            }

            // Mark job as processed
            $job->selection_sent_at = now();
            $job->save();
        }

        $this->info("Done.");
        return 0;
    }

}

