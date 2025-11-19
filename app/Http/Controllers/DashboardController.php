<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Retorna la vista dashboard/index.blade.php
        return view('dashboard.index');
    }
}
