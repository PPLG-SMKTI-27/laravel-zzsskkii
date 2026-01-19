<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $nama = 'Zaskia Rahmadiya';
        return view('project.index', compact('nama'));
    }
}
