<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    //
    use ResponseTrait;
    public function show($id){
        
        $user = User::find($id);
        if(!$user){
            return $this->failure(404,'not found');
        }
        return $this->success(200,[
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'education' => $user->education,
            'skills' => $user->skills,
            'cv_url' => $user->cv_url,
            'experinces' => $user->experiences,
            'langs' => $user->languages

        ]);
    }
    public function update(Request $request, $id)
{
    $user = User::find($id);

    if (!$user) {
        return $this->failure(404, 'User not found');
    }

    $validator = Validator::make($request->all(), [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'unique:users,email,' . $user->id],
        'phone' => ['nullable', 'string', 'max:20'],
        'education' => ['nullable', 'string'],
        'skills' => ['nullable', 'json'],
        'cv_url' => ['nullable', 'string'],
        'experiences' => ['nullable', 'array'],
        'experiences.*.title' => ['required_with:experiences', 'string', 'max:255'],
        'experiences.*.company' => ['required_with:experiences', 'string', 'max:255'],
        'experiences.*.duration' => ['required_with:experiences', 'string', 'max:255'],
        'experiences.*.description' => ['required_with:experiences', 'string'],
        'langs' => ['nullable', 'array'],
        'langs.*.name' => ['required_with:langs', 'string', 'max:255'],
        'langs.*.level' => ['required_with:langs', 'string','in:fluent,intermediate,basic'],
    ]);

    if ($validator->fails()) {
        return $this->failure(422, 'Validation errors', $validator->errors());
    }

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'education' => $request->education,
        'skills' => $request->skills,
        'cv_url' => $request->cv_url,
        'experiences' => $request->experiences ? json_encode($request->experiences) : null,
        'languages' => $request->langs ? json_encode($request->langs) : null,
    ]);

    return $this->success(200, [
        'message' => 'User updated successfully',
        'updated_at' => $user->updated_at
    ]);
}
    public function updateCv(Request $request,$id){
        $user = User::find($id);
        if(!$user){
            return $this->failure(404,'not found');
        }
        $validator = Validator::make($request->all(), [
        'file_field' => ['required', 'file', 'mimes:pdf', 'max:2048'], 
    ]);

    if ($validator->fails()) {
        return $this->failure(422, 'Validation errors', $validator->errors());
    }
    if ($user->cv_url) {
        $oldPath = str_replace(asset('storage') . '/', '', $user->cv_url);
        if (Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }
    $file = $request->file('file_field');
    //$file = $request->file('cv');
    $fileName = 'cv_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();

    $path = $file->storeAs('cvs', $fileName, 'public'); 
    $cvUrl = asset('storage/' . $path);

    $user->update(['cv_url' => $cvUrl]);
    return $this->success(200,['cv_url' => $cvUrl]);
    }
}
