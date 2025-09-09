<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Kartu ringkas
        $totalMedia      = Media::count();
        $verifiedMedia = Media::where('terverifikasi_dewan_redaksi', 'Ya')
                              ->where('pimpinan_media_tersertifikasi', 'Ya')
                              ->count();
        $unverifiedMedia = $totalMedia - $verifiedMedia;

        // ====== Status MOU ======
        $today        = Carbon::today();
        $in30Days     = $today->copy()->addDays(30)->endOfDay();

        // List per status
        $mouExpired = Media::whereNotNull('mou_end')
            ->whereDate('mou_end', '<=', $today)
            ->orderBy('mou_end', 'asc')
            ->get();

        $mouWarning = Media::whereNotNull('mou_end')
            ->whereDate('mou_end', '>', $today)
            ->whereDate('mou_end', '<=', $in30Days)
            ->orderBy('mou_end', 'asc')
            ->get();

        $mouActive = Media::whereNotNull('mou_end')
            ->whereDate('mou_end', '>', $in30Days)
            ->orderBy('mou_end', 'asc')
            ->get();

        // Hitung untuk grafik
        $mouExpiredCount = $mouExpired->count();
        $mouWarningCount = $mouWarning->count();
        $mouActiveCount  = $mouActive->count();

        return view('admin.dashboard', compact(
            'totalMedia', 'verifiedMedia', 'unverifiedMedia',
            'mouExpired', 'mouWarning', 'mouActive',
            'mouExpiredCount', 'mouWarningCount', 'mouActiveCount'
        ));
    }
}
