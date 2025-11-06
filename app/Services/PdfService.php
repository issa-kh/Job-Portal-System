<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfService
{
    /**
     * Generate and store PDF from CV data
     */
    public function generatePdf(array $cvData): string
    {
        $viewName = "cvTemplate";

        if (!view()->exists($viewName)) {
            $viewName = 'cvTemplate';
        }

        // Generate the PDF
        $pdf = Pdf::loadView($viewName, ['cv' => $cvData])
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
                'dpi' => 150,
                'enable_php' => false,
            ]);

        // Unique filename
        $filename = 'cv_' . uniqid() . '_' . time() . '.pdf';
        $path = 'cvs/' . $filename;

        // Save the file
        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    /**
     * Download PDF directly
     */
    public function downloadPdf(array $cvData, string $filename = 'my-cv.pdf', string $template = 'cvTemplate')
    {
        $viewName = "cvTemplate";

        if (!view()->exists($viewName)) {
            $viewName = 'cvTemplate';
        }

        return Pdf::loadView($viewName, ['cv' => $cvData])
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }

    /**
     * Stream PDF in browser
     */
    public function streamPdf(array $cvData, string $template = 'cvTemplate')
    {
        $viewName = "cvTemplate";

        if (!view()->exists($viewName)) {
            $viewName = 'cvTemplate';
        }

        return Pdf::loadView($viewName, ['cv' => $cvData])
            ->setPaper('a4', 'portrait')
            ->stream();
    }
}
