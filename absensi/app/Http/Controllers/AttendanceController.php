<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrToken;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function absen($token, Request $request)
    {
        $qr = QrToken::where('token', $token)->first();

        if (!$qr || Carbon::now()->greaterThan($qr->expired_at)) {
            return response()->json(['status' => 'failed', 'message' => 'QR Code tidak valid atau sudah expired'], 400);
        }

        $user = auth()->user(); // user login

        // Cek apakah sudah absen hari ini
        $already = Attendance::where('user_id', $user->id)
            ->where('date', Carbon::today())
            ->first();

        if ($already) {
            return response()->json(['status' => 'failed', 'message' => 'Anda sudah absen hari ini'], 400);
        }

        Attendance::create([
            'user_id' => $user->id,
            'date' => Carbon::today(),
            'time' => Carbon::now(),
            'status' => 'Hadir'
        ]);

        return response()->json(['status' => 'success', 'message' => 'Absen berhasil']);
    }
}

