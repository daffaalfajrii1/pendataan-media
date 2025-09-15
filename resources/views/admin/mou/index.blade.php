@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 text-gray-800">Syarat Pengajuan MOU</h1>
    <a href="{{ route('admin.mou.create') }}" class="btn btn-primary">
      <i class="fas fa-plus mr-1"></i> Tambah Dokumen
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card shadow">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead class="thead-light">
            <tr>
              <th style="width: 48px;">#</th>
              <th>Judul</th>
              <th>Diubah</th>
              <th class="text-right" style="width: 260px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($items as $i => $doc)
              <tr>
                <td>{{ $items->firstItem() + $i }}</td>
                <td>
                  <div class="font-weight-bold">{{ $doc->title }}</div>
                  @if($doc->description)
                    <div class="text-muted small">{{ Str::limit($doc->description, 100) }}</div>
                  @endif
                </td>
                <td class="text-muted">{{ $doc->updated_at->format('d M Y H:i') }}</td>
                <td class="text-right">
                  <a href="{{ route('admin.mou.view', $doc) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-eye"></i> Lihat
                  </a>
                  <a href="{{ route('admin.mou.download', $doc) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-download"></i> Download
                  </a>
                  <a href="{{ route('admin.mou.edit', $doc) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <form action="{{ route('admin.mou.destroy', $doc) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus dokumen ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">
                      <i class="fas fa-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted p-4">Belum ada dokumen.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    @if($items->hasPages())
      <div class="card-footer">{{ $items->links() }}</div>
    @endif
  </div>
</div>
@endsection
