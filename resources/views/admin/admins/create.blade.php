@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <h1 class="h3 mb-3 text-gray-800">Tambah Admin</h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card shadow">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.admins.store') }}">
        @csrf

        <div class="form-group">
          <label>Nama (opsional)</label>
          <input type="text" name="name" value="{{ old('name') }}" class="form-control">
        </div>

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
          <small class="text-muted">Min. 6 karakter</small>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">Batal</a>
      </form>
    </div>
  </div>
</div>
@endsection
