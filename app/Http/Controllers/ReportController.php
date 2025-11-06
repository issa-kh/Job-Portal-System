<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    //
    use ResponseTrait;

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'subject' => ['required','string'],
            'description' => ['nullable','string'],
            'entity_type' => ['required','string'],
            'entity_id' => ['required'],
            'user_id' => ['required']
        ]);
        if($validator->fails()){
            return $this->failure(422,'validation errors',$validator->errors());
        }
        $report = Report::create([
            'subject' => $request->subject,
            'description' => $request->description,
            'entity_type' => $request->entity_type,
            'entity_id' => $request->entity_id,
            'reporter_id' => $request->user_id
        ]);
        return $this->success(200,['id' => $report->id]);
    }
    public function index(Request $request)
    {
        $query = Report::with('reporter');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $query->where('subject', 'like', '%' . $request->q . '%');
        }
        $currentPage = $request->get('page', 1);

        $reports = $query->paginate(5);
        $data = $reports->map(function ($report) {
            return [
                'id' => $report->id,
                'subject' => $report->subject,
                'status' => $report->status,
                'reporter_name' => $report->reporter->name,
                'created_at' => $report->created_at
            ];
        });
        $meta = ['hasMore' => $reports->hasMorePages()];

        return $this->success(200, $data, $meta);
    }

    public function show($id)
    {
        $report = Report::with('reporter')->find($id);

        if (!$report) {
            return $this->failure('200', 'not found');
        }

        return $this->success(200, [
            'id' => $report->id,
            'subject' => $report->subject,
            'description' => $report->description,
            'entity_type' => $report->entity_type,
            'entity_id' => $report->entity_id,
            'reporter' => [
                'id' => $report->reporter->id,
                'name' => $report->reporter->name
            ]

        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'action' => ['required', 'in:resolve,dismiss,remove_content'],
            'note' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return $this->failure(422,'validation errors',$validator->errors());
        }

        $report = Report::find($id);
        if (!$report) {
            return $this->failure(404,'not found');
        }

        $report->status = 'closed';
        $report->save();

        return $this->success(200,[],false,'closed');
    }
}
