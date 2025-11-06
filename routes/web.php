<?php

use App\Models\GeneratedCv;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $cv = GeneratedCv::find(1);
    
    return view('cvTemplate',[
        'cv' => $cv->content
    ]);
});
