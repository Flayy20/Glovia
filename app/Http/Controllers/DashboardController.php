<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function history()
    {
        return view('history');
    }

    public function gesture()
    {
        return view('gesture');
    }

    public function settings()
    {
        return view('pengaturan');
    }
}