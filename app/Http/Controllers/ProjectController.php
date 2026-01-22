<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $nama = 'Zaskia Rahma Adiya';
        $projects = require app_path('Data/project.php');
        return view('project.index', compact('nama', 'projects'));
    }
}
