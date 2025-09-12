@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <h1 class="h3 mb-3 text-gray-800">Profil Admin</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @error('msg') <div class="alert alert-danger">{{ $message }}</div> @enderror

  <div class="row">
    <div class="col-lg-6">
      <div class="card shadow mb-4">
        <div class="card-header">Informasi Akun</div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', $admin->name) }}">
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
              <label>Username</label>
              <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                     value="{{ old('username', $admin->username) }}" required>
              @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
              <label>Password Baru <small class="text-muted">(opsional)</small></label>
              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
              @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
              <label>Foto Profil (jpg/png, maks 2MB)</label>
              <div class="d-flex align-items-center mb-2">
                <img src="{{ $admin->avatar_url }}" class="rounded mr-3" style="width:60px;height:60px;object-fit:cover;">
                <input type="file" name="avatar" accept="image/*" class="form-control-file @error('avatar') is-invalid @enderror">
              </div>
              @error('avatar') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
