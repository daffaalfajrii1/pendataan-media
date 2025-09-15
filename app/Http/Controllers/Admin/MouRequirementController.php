<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MouRequirement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MouRequirementController extends Controller
{
    public function index()
    {
        $items = MouRequirement::latest('updated_at')->paginate(12);
        return view('admin.mou.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mou.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'file'        => 'required|file|mimes:pdf|max:10240', // 10MB
        ]);

        // simpan file
        $path = $request->file('file')->store('mou', 'public');

        MouRequirement::create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path'   => $path,
            'file_name'   => $request->file('file')->getClientOriginalName(),
        ]);

        return redirect()->route('admin.mou.index')
            ->with('success', 'Syarat MOU berhasil ditambahkan.');
    }

    public function edit(MouRequirement $mou)
    {
        return view('admin.mou.edit', compact('mou'));
    }

    public function update(Request $request, MouRequirement $mou)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf|max:10240',
        ]);

        // ganti file jika ada upload baru
        if ($request->hasFile('file')) {
            if ($mou->file_path && Storage::disk('public')->exists($mou->file_path)) {
                Storage::disk('public')->delete($mou->file_path);
            }
            $path = $request->file('file')->store('mou', 'public');
            $mou->file_path = $path;
            $mou->file_name = $request->file('file')->getClientOriginalName();
        }

        $mou->title       = $data['title'];
        $mou->description = $data['description'] ?? null;
        $mou->save();

        return redirect()->route('admin.mou.index')
            ->with('success', 'Syarat MOU berhasil diperbarui.');
    }

    public function destroy(MouRequirement $mou)
    {
        if ($mou->file_path && Storage::disk('public')->exists($mou->file_path)) {
            Storage::disk('public')->delete($mou->file_path);
        }
        $mou->delete();

        return back()->with('success', 'Syarat MOU dihapus.');
    }

    // ====== View & Download ======
    public function view(MouRequirement $mou)
    {
        abort_unless($mou->file_path && Storage::disk('public')->exists($mou->file_path), 404);
        $full = Storage::disk('public')->path($mou->file_path);
        return response()->file($full, ['Content-Type' => 'application/pdf']);
    }

    public function download(MouRequirement $mou)
    {
        abort_unless($mou->file_path && Storage::disk('public')->exists($mou->file_path), 404);
        $full = Storage::disk('public')->path($mou->file_path);
        $name = $mou->file_name ?: 'Syarat_MOU.pdf';
        return response()->download($full, $name);
    }
}
