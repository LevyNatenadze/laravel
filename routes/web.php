<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function ()  {
    return view('jobs', ['jobs' => Job::all()]);
});

Route::get('/jobs/{id}', function (int $id) {
   return view('job', ['currentJob' => Job::find($id)]);

});

Route::get('/contact', function () {
    return view('contact');
});
