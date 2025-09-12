<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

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
}
