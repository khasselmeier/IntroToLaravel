<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;
use App\Models\QuitJob;

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function () {
    $jobs = Job::with('employer')->simplePaginate(3);

    return view('jobs', [
        'jobs' => $jobs
    ]);
});

Route::get('/jobs/{id}', function ($id) {
    $job = Job::findOrFail($id);

    return view('job', ['job' => $job]);
});

Route::get('/quitjobs', function () {
    $quitJobs = QuitJob::with('user')->simplePaginate(3);

    return view('quitjobs', ['quitJobs' => $quitJobs]);
});

Route::get('/quitjobs/{id}', function ($id) {
    $quitJob = QuitJob::findOrFail($id);

    return view('quitjob', ['quitJob' => $quitJob]);
});

Route::get('/contact', function () {
    return view('contact');
});
