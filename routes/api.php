<?php

use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Employer\ApplicationController as EmployerApplicationController;
use App\Http\Controllers\Employer\JobController as EmployerJobController;
use App\Http\Controllers\GenerateCvController;
use App\Http\Controllers\PrivacyRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('cv/generate/{id}',[GenerateCvController::class,'generateCv']);
Route::post('cv/{id}/download',[GenerateCvController::class, 'downloadGeneratedCV']);

Route::post('auth/login',[AuthController::class, 'login']);
Route::post('auth/signup',[AuthController::class, 'signup']);
Route::get('jobs',[JobController::class,'index']);
Route::get('jobs/{id}',[JobController::class, 'show']);
Route::get('applications',[ApplicationController::class, 'index']);
Route::get('applications/{id}',[ApplicationController::class, 'show']);
Route::post('applications',[ApplicationController::class, 'store']);
Route::get('employer/jobs',[EmployerJobController::class, 'index']);
Route::get('employer/jobs/{id}',[EmployerJobController::class,'show']);
Route::post('employer/jobs',[EmployerJobController::class,'store']);
Route::put('employer/jobs/{id}',[EmployerJobController::class,'update']);
Route::delete('employer/jobs/{id}',[EmployerJobController::class,'delete']);
Route::post('employer/jobs/{id}/publish',[EmployerJobController::class,'togglePublish']);
Route::get('employer/jobs/{id}/applications',[EmployerApplicationController::class, 'index']);
Route::post('applications/{id}/status',[EmployerApplicationController::class,'updateStatus']);
Route::get('profile/{id}',[ProfileController::class,'show']);
Route::post('profile/{id}',[ProfileController::class, 'update']);
Route::post('profile/{id}/cv',[ProfileController::class, 'updateCV']);
Route::get('admin/verify/queue',[AdminJobController::class,'index']);
Route::get('admin/verify/jobs/{id}',[AdminJobController::class,'show']);
Route::post('admin/verify/jobs/{id}/action',[AdminJobController::class,'updateVerificationStatus']);
Route::get('admin/reports',[ReportController::class, 'index']);
Route::get('admin/reports/{id}',[ReportController::class, 'show']);
Route::post('admin/reports/{id}/action',[ReportController::class, 'updateStatus']);
Route::post('reports',[ReportController::class, 'store']);
Route::get('privacy/requests',[PrivacyRequestController::class,'index']);
Route::get('privacy/requests/{id}',[PrivacyRequestController::class,'show']);
Route::post('privacy/requests',[PrivacyRequestController::class,'store']);
Route::post('privacy/requests/{id}/action',[PrivacyRequestController::class,'action']);
Route::get('privacy/exports/{id}/download',[PrivacyRequestController::class, 'download']);