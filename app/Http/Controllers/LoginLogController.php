<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;

class LoginLogController extends Controller
{
    public function index()
    {
        $logs = LoginLog::orderBy('created_at', 'desc')->paginate(20);
        return view('login-logs.index', compact('logs'));
    }
}
