<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    //
    use ResponseTrait;
    public function index(Request $request)
    {
        $employer_id = $request->query('user_id');
        $query = Job::where('employer_id', '=', $employer_id);

        if ($request->has('q') && $request->q) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('company', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }
        $query->orderBy('created_at', 'desc');

        $perPage = 5;
        $currentPage = $request->get('page', 1);

        $jobs = $query->paginate($perPage);
        if ($jobs->isEmpty()) {
            return $this->failure(404, 'there are not any');
        }
        $data = $jobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'location' => $job->location,
                'type' => $job->type,
                'remote' => $job->remote ? 1 : 0,
                'paid' => $job->paid ? 1 : 0,
                'published' => $job->published ? 1 : 0,
                'created_at' => $job->created_at->format('Y-m-d'),
            ];
        });
        $meta = [
            'hasMore' => $jobs->hasMorePages()
        ];

        return $this->success(200, $data, $meta);
    }
    public function show($id)
    {
        $job = Job::find($id);

        if (!$job) {
            return $this->failure(404, 'not found');

        }

        $data = [
            'id' => $job->id,
            'title' => $job->title,
            'location' => $job->location,
            'description' => $job->description,
            'type' => $job->type,
            'remote' => $job->remote ? 1 : 0,
            'paid' => $job->paid ? 1 : 0,
        ];

        return $this->success(200, $data);


    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employer_id' => ['required','exists:users,id'],
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'company' => ['required','string'],
            'location' => ['nullable', 'string'],
            'type' => ['required','in:internship,entry'],
            'paid' => ['required','boolean'],
            'remote' => ['required','boolean']

        ]);
        if($validator->fails()){
            return $this->failure(422,'validation errors',$validator->errors());
        }
        $job = Job::create([
            'employer_id' => $request->employer_id,
            'title' => $request->title,
            'description' => $request->description,
            'company' => $request->company,
            'location' => $request->location,
            'type' => $request->type,
            'paid' => $request->paid,
            'remote' => $request->remote,
            'published' => 0
        ]);
        return $this->success(201,['id' => $job->id,'title' => $job->title,'published' => $request->published ? 1 : 0]);
    }
    public function update(Request $request, $id)
    {
        $job = Job::find($id);
        if(!$job){
            return $this->failure(404,'not found');
        }
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'company' => ['required','string'],
            'location' => ['nullable', 'string'],
            'type' => ['required','in:internship,entry'],
            'paid' => ['required','boolean'],
            'remote' => ['required','boolean']

        ]);
        if($validator->fails()){
            return $this->failure(422,'validation errors',$validator->errors());
        }
        $job->update($request->all());
        return $this->success(200,[
            'id' => $job->id,
            'title' => $job->title,
            'updated_at' => $job->updated_at
        ]);

    }
    public function delete($id){
        $job = Job::find($id);
        if(!$job){
            return $this->failure(404,'not found');
        }
        $job->delete();
        return $this->success(204);
    }
    public function togglePublish(Request $request,$id){
        $job = Job::find($id);
        if(!$job){
            return $this->failure(404,'not found');
        }
        $validator = Validator::make($request->all(),[
            'publish' => ['required','boolean']
        ]);
        if($validator->fails()){
            return $this->failure(422,'validation errors',$validator->errors());
        }
        $job->published = $request->publish;
        $job->save();
        return $this->success(200,['id' => $job->id, 'published' => $job->published ? 1 : 0]);
    }
}
