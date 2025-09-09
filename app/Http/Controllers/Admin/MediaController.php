<?php

namespace App\Http\Controllers\Admin;

use App\Models\Media;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
    $q      = trim((string) $request->query('q'));
    $status = $request->query('status'); // 'verified' | 'unverified' | null

    $mediaQuery = Media::query();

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

    // Verified = keduanya "Ya"
    if ($status === 'verified') {
        $mediaQuery->where('terverifikasi_dewan_redaksi', 'Ya')
                   ->where('pimpinan_media_tersertifikasi', 'Ya');
    } elseif ($status === 'unverified') {
        $mediaQuery->where(function ($w) {
            $w->whereNull('terverifikasi_dewan_redaksi')
              ->orWhere('terverifikasi_dewan_redaksi', '!=', 'Ya')
              ->orWhereNull('pimpinan_media_tersertifikasi')
              ->orWhere('pimpinan_media_tersertifikasi', '!=', 'Ya');
        });
    }

    $media = $mediaQuery->latest('id')->paginate(20)->withQueryString();

    return view('admin.media.index', compact('media', 'q', 'status'));
    }


    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        // slug unik dari nama
        $data['slug'] = $this->makeUniqueSlug($request->nama);

        // upload file (sertifikat & logo)
        $data = $this->handleUploads($request, $data);

        Media::create($data);

        return redirect()->route('media.index')->with('success', 'Media berhasil ditambahkan.');
    }

    // route model binding by slug (Model Media sudah getRouteKeyName() = 'slug')
    public function show(Media $media)
    {
        return view('admin.media.show', compact('media'));
    }

    public function edit(Media $media)
    {
        return view('admin.media.edit', compact('media'));
    }

    public function update(Request $request, Media $media)
    {
        $data = $this->validateData($request);

        // jika nama berubah, hitung slug unik baru; jika tidak, pertahankan slug lama
        if ($request->nama !== $media->nama) {
            $data['slug'] = $this->makeUniqueSlug($request->nama, $media->id);
        } else {
            $data['slug'] = $media->slug;
        }

        // upload file (hapus lama jika diganti)
        $data = $this->handleUploads($request, $data, $media);

        $media->update($data);

        return redirect()->route('media.index')->with('success', 'Media berhasil diperbarui.');
    }

    public function destroy(Media $media)
    {
        // hapus file terkait
        if ($media->sertifikat_pdf) {
            Storage::disk('public')->delete($media->sertifikat_pdf);
        }
        if ($media->logo_media) {
            Storage::disk('public')->delete($media->logo_media);
        }

        $media->delete();

        return redirect()->route('media.index')->with('success', 'Media berhasil dihapus.');
    }

    /**
     * ====== PDF HANDLERS ======
     * VIEW: tampilkan PDF inline (hindari auto-download oleh IDM)
     * DOWNLOAD: paksa unduh dengan nama file yang rapi
     */
    public function viewSertifikat(Media $media)
    {
        if (!$media->sertifikat_pdf || !Storage::disk('public')->exists($media->sertifikat_pdf)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($media->sertifikat_pdf);
        $fileName = $media->sertifikat_pdf_name ?? basename($path);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function downloadSertifikat(Media $media)
    {
        if (!$media->sertifikat_pdf || !Storage::disk('public')->exists($media->sertifikat_pdf)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($media->sertifikat_pdf);
        $fileName = $media->sertifikat_pdf_name ?? basename($path);

        return response()->download($path, $fileName, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    /**
     * ====== VALIDATION ======
     */
    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama'                           => 'required|string|max:255',
            'terverifikasi_dewan_redaksi'    => 'nullable|in:Ya,Tidak',
            'nama_pimpinan_media'            => 'nullable|string|max:255',
            'pimpinan_media_tersertifikasi'  => 'nullable|in:Ya,Tidak',
            'nama_wartawan'                  => 'nullable|string|max:255',
            'sertifikat_pdf'                 => 'nullable|mimes:pdf|max:4096',
            'alamat_media'                   => 'nullable|string',
            'link_media'                     => 'nullable|url',
            'logo_media'                     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'naungan_pt'                     => 'nullable|string|max:255',
            'direktur'                       => 'nullable|string|max:255',
            'mou_start'                      => 'nullable|date',
            'mou_end'                        => 'nullable|date|after_or_equal:mou_start'
        ]);
    }

    /**
     * ====== UPLOAD HANDLER ======
     * Simpan sertifikat & logo dengan nama file rapi, hapus file lama jika diganti
     * serta simpan nama asli sertifikat di kolom `sertifikat_pdf_name`
     */
    private function handleUploads(Request $request, array $data, Media $media = null): array
    {
        // === Sertifikat PDF ===
        if ($request->hasFile('sertifikat_pdf')) {
            if ($media && $media->sertifikat_pdf) {
                Storage::disk('public')->delete($media->sertifikat_pdf);
            }

            $file = $request->file('sertifikat_pdf');

            $originalName = $file->getClientOriginalName();
            $ext  = $file->getClientOriginalExtension();
            $base = pathinfo($originalName, PATHINFO_FILENAME);

            // contoh: "permohonan-akses-vpn-pdn-1-20250820-101212.pdf"
            $safeName = Str::slug($base) . '-' . now()->format('YmdHis') . '.' . $ext;

            $storedPath = $file->storeAs('sertifikat', $safeName, 'public');

            $data['sertifikat_pdf'] = $storedPath;
            $data['sertifikat_pdf_name'] = $originalName;
        }

        // === Logo ===
        if ($request->hasFile('logo_media')) {
            if ($media && $media->logo_media) {
                Storage::disk('public')->delete($media->logo_media);
            }

            $logoFile = $request->file('logo_media');
            $extLogo  = $logoFile->getClientOriginalExtension();
            $baseLogo = pathinfo($logoFile->getClientOriginalName(), PATHINFO_FILENAME);

            // contoh: "logo-nama-file-20250820-101212.jpg"
            $safeLogo = 'logo-' . Str::slug($baseLogo) . '-' . now()->format('YmdHis') . '.' . $extLogo;

            $storedLogo = $logoFile->storeAs('logo', $safeLogo, 'public');

            $data['logo_media'] = $storedLogo;
        }

        return $data;
    }

    /**
     * ====== SLUG GENERATOR ======
     * Buat slug unik dari `nama` (judul, judul-2, judul-3, ...)
     */
    private function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (
            Media::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
