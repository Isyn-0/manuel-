<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class PortfolioController extends Controller
{
    public function index()
    {
        // Ambil data profile pertama
        $profile = DB::table('profiles')->first();

        // Ambil data pendidikan diurutkan berdasarkan tahun terbaru
        $educations = DB::table('educations')->orderBy('start_year', 'desc')->get();

        // Ambil data proyek & keahlian
        $projects = DB::table('projects')->get();
        $skills = DB::table('skills')->get();

        // Kirimkan data ke view 'portfolio'
        return view('portfolio', [
            'profile' => $profile,
            'educations' => $educations,
            'projects' => $projects,
            'skills' => $skills
        ]);
    }
}