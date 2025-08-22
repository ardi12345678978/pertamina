<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrToken;
use App\Models\Attendance;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan');
    }

    public function store(Request $request)
    {
        $token = $request->input('token');

        // cek apakah token valid
        $qr = QrToken::where('token', $token)
            ->where('expires_at', '>', now())
            ->first();

        if ($qr) {
            // simpan data absensi
            Attendance::create([
                'user_id' => 1, // nanti bisa diganti user login
                'scanned_at' => now(),
            ]);

            return response()->json(['success' => true, 'message' => 'Absen berhasil!']);
        }

        return response()->json(['success' => false, 'message' => 'QR tidak valid atau sudah kadaluarsa.']);
    }
}
