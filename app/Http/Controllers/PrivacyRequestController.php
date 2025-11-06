<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\PrivacyRequest;
use App\Models\Report;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PrivacyRequestController extends Controller
{
    //
    use ResponseTrait;
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:export,delete',
            'note' => 'nullable|string|max:1000',
        ]);
        if ($validator->fails()) {
            return $this->failure(422, 'validation errors', $validator->errors());
        }
        $privacyRequest = PrivacyRequest::create([
            'user_id' => $request->user_id,
            'type' => $request->type,
            'note' => $request->note,
            'status' => 'open'
        ]);
        return $this->success(201, [
            'id' => $privacyRequest->id,
            'type' => $privacyRequest->type,
            'status' => $privacyRequest->status,
            'created_at' => $privacyRequest->created_at
        ]);
    }
    public function index(Request $request)
    {
        $query = PrivacyRequest::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', '=', $request->user_id);
        }
        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('note', 'like', "%{$searchTerm}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', '=', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', '=', $request->type);
        }
        $currentPage = $request->query('page', 1);
        $requests = $query->paginate(5);
        if ($requests->isEmpty()) {
            return $this->failure(404, 'there is no requests');
        }
        $data = $requests->map(function ($request) {
            return [
                'id' => $request->id,
                'status' => $request->status,
                'type' => $request->type,
                'created_at' => $request->created_at
            ];
        });
        return $this->success(200, $data);
    }
    public function show($id)
    {
        $request = PrivacyRequest::find($id);
        if (!$request) {
            return $this->failure(404, 'not found');
        }
        return $this->success(200, [
            'id' => $request->id,
            'user_id' => $request->user_id ?? 'deleted account',
            'type' => $request->type,
            'status' => $request->status,
            'note' => $request->note,
            'created_at' => $request->created_at,

        ]);

    }
    public function action(Request $request, $id)
    {
        $privacyRequest = PrivacyRequest::find($id);
        if (!$privacyRequest) {
            return $this->failure(404, 'not found');
        }
        $validator = Validator::make($request->all(), [
            'action' => ['required', 'in:approve,deny,complete'],
            'note' => ['nullable', 'string']
        ]);
        if ($validator->fails()) {
            return $this->failure(422, 'validation errors', $validator->errors());
        }
        $action = $request->action;
        switch ($action) {
            case 'approve':
                if ($privacyRequest->type == 'delete') {
                    $privacyRequest->user->delete();
                    $privacyRequest->status = 'approved';
                    $privacyRequest->save();
                }
                if ($privacyRequest->type == 'export') {
                    $applications = Application::where('user_id', '=', $privacyRequest->user_id)->get();
                    $reports = Report::where('reporter_id', '=', $privacyRequest->user_id)->get();
                    $data = [
                        'user_id' => $privacyRequest->user_id,
                        'applications' => $applications,
                        'reports' => $reports,
                    ];
                    $fileName = 'export_' . $privacyRequest->user_id . '_' . Str::random(8) . '.json';
                    Storage::disk('public')->put('exports/' . $fileName, json_encode($data, JSON_PRETTY_PRINT));
                    $downloadUrl = asset('storage/exports/' . $fileName);
                    $privacyRequest->export_file_path = $downloadUrl;
                    $privacyRequest->status = 'approved';
                    $privacyRequest->save();

                }
                return $this->success(200, [], false, $privacyRequest->status);
            case 'deny':
                $privacyRequest->status = 'denied';
                $privacyRequest->save();
                return $this->success(200, [], false, $privacyRequest->status);
            case 'complete':
                $privacyRequest->status = 'completed';
                $privacyRequest->save();
                return $this->success(200, [], false, $privacyRequest->status);
        }

    }
    public function download(Request $request, $id)
    {
        $privacyRequest = PrivacyRequest::where('id', $id)->first();

        if (!$privacyRequest || !$privacyRequest->export_file_path) {
            return response()->json([
                'error' => 'Export file not found'
            ], 404);
        }

        $filePath = $privacyRequest->export_file_path;
        $filePath = str_replace(asset('storage') . '/', '', $privacyRequest->export_file_path);

        if (!Storage::disk('public')->exists($filePath)) {
            return response()->json([
                'error' => 'Export file not found1'
            ], 404);
        }

        return Storage::disk('public')->download($filePath, "export_{$id}.json", [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="export_' . $id . '.json"'
        ]);
    }
}
