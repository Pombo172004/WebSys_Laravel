<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard for authenticated users.
     */
    public function index(Request $request): View
    {
        return view('dashboard', ['user' => $request->user()]);
    }
}
