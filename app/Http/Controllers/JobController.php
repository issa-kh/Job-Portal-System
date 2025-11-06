<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class JobController extends Controller
{
    use ResponseTrait;
    /**
     * Display a listing of jobs with search, filters, and pagination
     * 
     * GET /api/jobs
     * Query Parameters:
     * - q: string (search query)
     * - page: int (page number, default: 1)
     * - remote: 0|1 (filter by remote)
     * - paid: 0|1 (filter by paid)
     * - type: internship|entry (filter by type)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Job::published()
            ->verified()
            ->with('employer:id,name');

        if ($request->has('q') && $request->q) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('company', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->has('remote')) {
            $query->where('remote', (bool) $request->remote);
        }

        if ($request->has('paid')) {
            $query->where('paid', (bool) $request->paid);
        }

        if ($request->has('type') && in_array($request->type, ['internship', 'entry'])) {
            $query->where('type', $request->type);
        }

        $query->orderBy('created_at', 'desc');

        $perPage = 5;
        $currentPage = $request->get('page', 1);
        
        $jobs = $query->paginate($perPage);
        if($jobs->isEmpty()){
            return $this->failure(404,'there are not any jobs');
        }

        // Format response
        $data = $jobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'company' => $job->company,
                'location' => $job->location,
                'type' => $job->type,
                'remote' => $job->remote ? 1 : 0,
                'paid' => $job->paid ? 1 : 0,
                'created_at' => $job->created_at->format('Y-m-d'),
            ];
        });
        $meta=[
                'hasMore' => $jobs->hasMorePages()];

        return $this->success(200,$data,$meta);
        
    }

    /**
     * Display the specified job
     * 
     * GET /api/jobs/{id}
     */
    public function show(string $id): JsonResponse
    {
        $job = Job::published()->verified()->with('employer:id,name')
            ->find($id);

        if (!$job) {
            return $this->failure(404,'not found');
            
        }

        // Format response
        $data = [
            'id' => $job->id,
            'title' => $job->title,
            'company' => $job->company,
            'location' => $job->location,
            'description' => $job->description,
            'requirements' => $job->requirements ?? [],
            'type' => $job->type,
            'remote' => $job->remote ? 1 : 0,
            'paid' => $job->paid ? 1 : 0,
            'latitude' => $job->latitude ? (float) $job->latitude : null,
            'longitude' => $job->longitude ? (float) $job->longitude : null,
            'images' => $job->images ?? [],
            'website' => $job->website,
            'apply_url' => $job->apply_url,
            'links' => $job->links ?? [],
            'created_at' => $job->created_at->format('Y-m-d'),
        ];

        return $this->success(200,$data);
    }
}