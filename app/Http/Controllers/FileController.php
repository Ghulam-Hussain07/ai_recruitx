<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\JobApplication;
use Barryvdh\DomPDF\Facade\Pdf;
class FileController extends Controller
{
    public function viewReport($applicationId)
    {
        $app = JobApplication::findOrFail($applicationId);

        if (!$app->report_path) {
            abort(404, 'No report path found in database.');
        }

        // Normalize slashes for Windows
        $relativePath = str_replace('\\', '/', $app->report_path);
        $fullPath = storage_path('app/' . $relativePath);

        if (!file_exists($fullPath)) {
            Log::warning("Report file not found: " . $fullPath);
            abort(404, 'Report file not found.');
        }

        $content = file_get_contents($fullPath);

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }
    // ✅ NEW: Download Report as PDF
public function downloadReportPdf($applicationId)
{
    $app = JobApplication::findOrFail($applicationId);

    if (!$app->report_path) {
        abort(404, 'No report path found in database.');
    }

    // Normalize path slashes
    $relativePath = str_replace('\\', '/', $app->report_path);

    // Ensure correct base path
    $fullPath = storage_path('app/' . ltrim($relativePath, '/'));

    if (!file_exists($fullPath)) {
        Log::error("Report file not found: $fullPath");
        abort(404, 'Report file not found at: ' . $fullPath);
    }

    $content = file_get_contents($fullPath);

    // Generate PDF using DomPDF
    $pdf = Pdf::loadView('pdf.report', [
        'app' => $app,
        'content' => $content
    ]);

    // Return as a download
    return $pdf->download('Candidate_Report_' . $app->name . '.pdf');
}


}