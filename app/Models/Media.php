<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'terverifikasi_dewan_redaksi',
        'nama_pimpinan_media',
        'pimpinan_media_tersertifikasi',
        'nama_wartawan',
        'sertifikat_pdf',
        'sertifikat_pdf_name',
        'alamat_media',
        'link_media',
        'logo_media',
        'naungan_pt',
        'direktur',
        'mou_start',
        'mou_end',
        
    ];
    protected $casts = [
    'mou_start' => 'date',
    'mou_end'   => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        // Generate slug unik saat create
        static::creating(function ($media) {
            $media->slug = static::uniqueSlug($media->nama);
        });

        // Generate slug unik saat update HANYA jika nama berubah
        static::updating(function ($media) {
            if ($media->isDirty('nama')) {
                $media->slug = static::uniqueSlug($media->nama, $media->id);
            }
        });
    }

    // Helper untuk buat slug unik
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}