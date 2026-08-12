<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    $profile = DB::table('profiles')->first();
    $educations = DB::table('educations')->get();
    $projects = DB::table('projects')->get();
    $skills = DB::table('skills')->get();

    return view('portfolio', compact('profile', 'educations', 'projects', 'skills'));
});