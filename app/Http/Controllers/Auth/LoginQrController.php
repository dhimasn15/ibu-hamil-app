<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Events\Login; 

use Carbon\Carbon;
use App\Models\LoginLog;

class LoginQrController extends Controller
{
    public function show()
    {
        return view('auth.login-qr');
    }

    public function process(Request $request)
    {
        $qrCode = $request->input('qr_code');
        $user = User::where('qr_code', $qrCode)->first();

        if ($user) {
            Auth::login($user);

           LoginLog::create([
        'user_id'      => $user->id,
        'ip_address'   => $request->ip(),
        'user_agent'   => $request->userAgent(),
        'logged_in_at' => Carbon::now(),
    ]);


            return response()->json([
                'success' => true,
                'redirect' => route('ibu-hamil.index'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'QR Code tidak valid.',
        ]);
    }
}
