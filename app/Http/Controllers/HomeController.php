<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\SiteSetting;
use App\Models\MouRequirement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class HomeController extends Controller
{
    /**
     * Halaman landing/public: daftar media + statistik.
     */
    public function index(Request $request)
    {
        // =========================
        // Statistik (konsisten dgn admin: dua-duanya harus "Ya")
        // =========================
        $totalMedia    = Media::count();
        $verifiedCount = Media::where('terverifikasi_dewan_redaksi', 'Ya')
                              ->where('pimpinan_media_tersertifikasi', 'Ya')
                              ->count();
        $unverified    = $totalMedia - $verifiedCount;

        // =========================
        // Pencarian & Filter
        // =========================
        $q      = trim((string) $request->query('q'));
        $status = $request->query('status'); // 'verified' | 'unverified' | null

        $mediaQuery = Media::query();

        // Search bebas di beberapa kolom
        if ($q !== '') {
            $mediaQuery->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('nama_pimpinan_media', 'like', "%{$q}%")
                  ->orWhere('nama_wartawan', 'like', "%{$q}%")
                  ->orWhere('alamat_media', 'like', "%{$q}%")
                  ->orWhere('naungan_pt', 'like', "%{$q}%")
                  ->orWhere('direktur', 'like', "%{$q}%");
            });
        }

        // Filter status verifikasi (menggunakan aturan: dua-duanya harus "Ya")
        if ($status === 'verified') {
            $mediaQuery->where('terverifikasi_dewan_redaksi', 'Ya')
                       ->where('pimpinan_media_tersertifikasi', 'Ya');
        } elseif ($status === 'unverified') {
            // Salah satu tidak "Ya" atau null => unverified
            $mediaQuery->where(function ($w) {
                $w->where('terverifikasi_dewan_redaksi', '!=', 'Ya')
                  ->orWhereNull('terverifikasi_dewan_redaksi')
                  ->orWhere('pimpinan_media_tersertifikasi', '!=', 'Ya')
                  ->orWhereNull('pimpinan_media_tersertifikasi');
            });
        }

        // =========================
        // Pagination (8 per halaman) + urut terbaru
        // =========================
        $media = $mediaQuery->latest('id')
                            ->simplePaginate(8)   // panah prev/next
                            ->withQueryString();  // pertahankan query (q, status)

        $settings = SiteSetting::first(); 

        // Kirim ke view
        return view('home.index', compact(
            'media','totalMedia','verifiedCount','unverified','q','status','settings'
        ));
    }
    public function mediaIndex(Request $request)
    {
    // ----- Filter & search (sama seperti home) -----
    $q      = $request->query('q');
    $status = $request->query('status'); // verified|unverified|null

    $mediaQuery = Media::query();

    if ($q) {
        $mediaQuery->where(function ($w) use ($q) {
            $w->where('nama', 'like', "%{$q}%")
              ->orWhere('nama_pimpinan_media', 'like', "%{$q}%")
              ->orWhere('nama_wartawan', 'like', "%{$q}%")
              ->orWhere('alamat_media', 'like', "%{$q}%");
        });
    }

    // verified = keduanya Ya (dewan redaksi & pimpinan tersertifikasi)
    if ($status === 'verified') {
        $mediaQuery->where(function ($w) {
            $w->whereRaw("LOWER(COALESCE(terverifikasi_dewan_redaksi,'')) = 'ya'")
              ->whereRaw("LOWER(COALESCE(pimpinan_media_tersertifikasi,'')) = 'ya'");
        });
    } elseif ($status === 'unverified') {
        $mediaQuery->where(function ($w) {
            $w->whereRaw("LOWER(COALESCE(terverifikasi_dewan_redaksi,'')) <> 'ya'")
              ->orWhereRaw("LOWER(COALESCE(pimpinan_media_tersertifikasi,'')) <> 'ya'");
        });
    }

    // Muat lebih banyak dari home (misal 18 per halaman)
    $media = $mediaQuery->latest('id')->paginate(18)->withQueryString();

    // Angka ringkas untuk header kecil (opsional)
    $totalMedia    = Media::count();
    $verifiedCount = Media::whereRaw("LOWER(COALESCE(terverifikasi_dewan_redaksi,'')) = 'ya'")
                          ->whereRaw("LOWER(COALESCE(pimpinan_media_tersertifikasi,'')) = 'ya'")
                          ->count();
    $unverified    = $totalMedia - $verifiedCount;

    return view('home.media-index', compact(
        'media', 'q', 'status', 'totalMedia', 'verifiedCount', 'unverified'
    ));
    }

    public function mouIndex()
    {
    $items = MouRequirement::latest('updated_at')->paginate(9);
    return view('home.mou', compact('items'));
    }
    public function mouView(MouRequirement $mou)
{
    abort_unless($mou->file_path && Storage::disk('public')->exists($mou->file_path), 404);
    $full = Storage::disk('public')->path($mou->file_path);
    return response()->file($full, ['Content-Type' => 'application/pdf']);
}

    public function mouDownload(MouRequirement $mou)
    {
    abort_unless($mou->file_path && Storage::disk('public')->exists($mou->file_path), 404);
    $full = Storage::disk('public')->path($mou->file_path);
    $name = $mou->file_name ?: 'Syarat_MOU.pdf';
    return response()->download($full, $name);
    }

}
