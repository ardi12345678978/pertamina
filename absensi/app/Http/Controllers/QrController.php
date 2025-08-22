<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\QrToken;

class QrController extends Controller
{
    public function show()
    {
        // Hapus token lama biar DB bersih
        QrToken::where('expired_at', '<', Carbon::now())->delete();

        // Generate token unik
        $token = Str::random(20);
        $expiredAt = Carbon::now()->addSeconds(20); // expired 20 detik

        QrToken::create([
            'token' => $token,
            'expired_at' => $expiredAt
        ]);

        // Generate QR
        $qr = QrCode::size(300)->generate(url('/absen/'.$token));

        return view('qr.show', compact('qr'));
    }
}
