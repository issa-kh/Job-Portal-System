<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    use ResponseTrait;
    //
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'job_id' => ['required','exists:jobs,id'],
            'user_id' => ['required','exists:users,id'],
            'cv_url' => ['nullable','string'],
            'cover_letter' => ['nullable','string']
        ]);
        if($validator->fails()){
            return $this->failure('422','validation errors',$validator->errors());
        }
        if(Application::where('user_id','=',$request->user_id)->where('job_id','=',$request->job_id)->first()){
            return $this->failure(400,'you apply for this job already');
        }
        $application = Application::create([
            'job_id' => $request->job_id,
            'user_id' => $request->user_id,
            'cv_url' => $request->cv_url,
            'cover_letter' => $request->cover_letter,
            'status' => 'pending'
        ]);
        return $this->success(201,[
            'id' => $application->id,
            'job_id' => $application->job_id,
            'user_id' => $application->user_id,
            'status' => $application->status,
            'created_at' => $application->created_at
        ]);
    }
    public function index(Request $request){
        $applications = Application::where('user_id','=',$request->user_id)->paginate(5);
        if($applications->isEmpty()){
            return $this->failure(404,'there are not any applications');
        }
        $data = $applications->map(function($application){
            
            return [
                'id' => $application->id,
                'job_title' => $application->job->title,
                'company' => $application->job->company,
                'status' => $application->status,
                'created_at' => $application->created_at
            ];
        

        });
        $meta = ['hasMore' =>$applications->hasMorePages()];
        return $this->success(200,$data,$meta);
        
    }
    public function show($id){
        $application = Application::find($id);
        if(!$application){
            return $this->failure('404','application is not found');
        }
        return $this->success(200,[
            'id' => $application->id,
            'user' => [
                'id' => $application->user->id,
                'name' => $application->user->name,
                'email' => $application->user->email,
                'phone' => $application->user->phone

            ],
            'job_id' => $application->job->id,
            'status' => $application->status,
            'cv_url' => $application->cv_url,
            'cover_letter' => $application->cover_letter,
            'created_at' => $application->created_at,
            'history' => $application->history
        ]);

    }
}
