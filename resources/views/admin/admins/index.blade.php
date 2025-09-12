@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 text-gray-800">Daftar Admin</h1>
    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">+ Tambah Admin</a>
  </div>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @error('msg') <div class="alert alert-danger">{{ $message }}</div> @enderror

  <div class="card shadow">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Username</th>
              <th>Avatar</th>
              <th style="width:150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($admins as $a)
              <tr>
                <td>{{ $loop->iteration + ($admins->currentPage()-1)*$admins->perPage() }}</td>
                <td>{{ $a->name ?? '—' }}</td>
                <td>{{ $a->username }}</td>
                <td>
                  <img src="{{ $a->avatar ? asset('storage/'.$a->avatar) : asset('images/default-avatar.png') }}"
                       style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                </td>
                <td>
                  <form action="{{ route('admin.admins.destroy', $a) }}" method="POST"
                        onsubmit="return confirm('Hapus admin ini?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" {{ auth('admin')->id()===$a->id ? 'disabled' : '' }}>
                      Hapus
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted">Belum ada admin.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="p-3">
        {{ $admins->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
