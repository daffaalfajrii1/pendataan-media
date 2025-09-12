<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = Admin::orderBy('id','desc')->paginate(10);
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'nullable|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username',
            'password' => ['required', Password::min(6)],
        ]);

        

        Admin::create($data);

        return redirect()->route('admin.admins.index')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function destroy(Admin $admin)
    {
        // opsional: cegah hapus diri sendiri
        if (auth('admin')->id() === $admin->id) {
            return back()->withErrors(['msg' => 'Tidak dapat menghapus akun sendiri.']);
        }
        $admin->delete();
        return back()->with('success', 'Admin dihapus.');
    }
}
