<?php

namespace App\Http\Controllers;

use App\Models\GeneratedCv;
use App\Models\User;
use App\Services\AiService;
use App\Services\PdfService;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use OpenAI\Laravel\Facades\OpenAI;

class GenerateCvController extends Controller
{
    //
    use ResponseTrait;
    public function generateCv($id)
{
    $user = User::find($id);
    if (!$user) {
        return $this->failure(404, 'not found');
    }
    
    $aiService = new AiService();
    $response = $aiService->generateCvContent($user);

    // احصل على السجل الموجود أو أنشئ واحد جديد
    $generated_cv = GeneratedCv::firstOrNew(['user_id' => $id]);
    
    // احذف الملف القديم إن وجد
    if ($generated_cv->pdf_path && Storage::disk('public')->exists($generated_cv->pdf_path)) {
        Storage::disk('public')->delete($generated_cv->pdf_path);
    }
    
    // توليد PDF الجديد
    $pdfService = new PdfService();
    $path = $pdfService->generatePdf($response);
    
    if (!$path) {
        return $this->failure(500, 'Failed to generate PDF');
    }
    
    // تحديث أو حفظ البيانات
    $generated_cv->content = $response;
    $generated_cv->pdf_path = $path;
    $generated_cv->save();
    
    return $this->success(200, [
        'cv_path' => asset('storage/' . $path)
    ]);
}
    public function downloadGeneratedCV($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->failure(404, 'not found');
        }
        $generatedCv = GeneratedCv::where('user_id', '=', $id)->orderBy('created_at', 'desc')->first();
        if (!$generatedCv) {
            return $this->failure(404, 'there is no generated cv');
        }

        $cvPath = $generatedCv->pdf_path;
        return response()->download(storage_path('app/public/' . $cvPath));
    }
}



