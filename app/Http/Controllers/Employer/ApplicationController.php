<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    //
    use ResponseTrait;
    public function index(Request $request,$id){
        $job = Job::find($id);
        if(!$job){
            return $this->failure(404,'job is not found');
        }
        $applications = $job->applications();
        
        if($request->has('q') && $request->q){
        $search = $request->q;

        $applications->whereHas('user', function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $applications = $applications->paginate(5);
    $currentPage = $request->get('page', 1);
    $meta = [ 'hasMorePages' => $applications->hasMorePages()];

    if ($applications->isEmpty()) {
        return $this->failure(404, 'No applications found for this job');
    }
    $data = $applications->map(function($application){
        return [
            'id' => $application->id,
            'applicant_name' => $application->user->name,
            'email' => $application->user->email,
            'status' => $application->status,
            'created_at' => $application->created_at
        ];
    });

    return $this->success(200, $data,$meta);
    }
    public function updateStatus(Request $request,$id){
        $application = Application::find($id);
        if(!$application){
            return $this->failure(404,'application is not found');
        }
        $validator = Validator::make($request->all(),[
            'status' => ['required','in:pending,review,interview,accepted,rejected'],
            'note' => ['nullable','string']
        ]);
        if($validator->fails()){
            return $this->failure(404,'validation errors',$validator->errors());
        }
        $application->status = $request->status;
        $application->save();
        $application->history()->latest()->update(['note' => $request->note]);
        return $this->success(200,[
            'id' => $application->id,
            'status' => $application->status,
            'updated_at' => $application->updated_at]);

    }
}
