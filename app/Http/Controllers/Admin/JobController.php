<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    //
    use ResponseTrait;
    public function index(Request $request){
            $query = Job::query();
        if ($request->has('q') && $request->q) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('company', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }
         $perPage = 5;
        $currentPage = $request->get('page', 1);
        
        $jobs = $query->paginate($perPage);
        if($jobs->isEmpty()){
            return $this->failure(404,'there are not any jobs');
        }
        $data = $jobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'company' => $job->company,
                'submitted_at' => $job->created_at
            ];
        });
         $meta=[
                'hasMore' => $jobs->hasMorePages()];
        return $this->success(200,$data,$meta);
        }
        public function show($id){
            $job = Job::find($id);

        if (!$job) {
            return $this->failure(404, 'not found');

        }

        $data = [
            'id' => $job->id,
            'title' => $job->title,
            'description' => $job->description,
            'type' => $job->type,
            'remote' => $job->remote ? 1 : 0,
            'paid' => $job->paid ? 1 : 0,
        ];

        return $this->success(200, $data);
        }
        public function updateVerificationStatus(Request $request,$id){
            $job = Job::find($id);
            if(!$job){
                return $this->failure(404,'not found');
            }
            $validator = Validator::make($request->all(),[
                'action' => ['required','in:approve,reject'],
            ]);
            if($validator->fails()){
                return $this->failure(422,'validation errors',$validator->errors());
            }
            if($request->action == 'approve'){
                $job->verification_status = 'approved';
            }
            if($request->action == 'reject'){
                $job->verification_status = 'rejected';
            }
            $job->save();
            return $this->success(200,[],[],$job->verification_status);

        }
}
