@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 text-gray-800">Edit Syarat MOU</h1>
    <a href="{{ route('admin.mou.index') }}" class="btn btn-secondary">Kembali</a>
  </div>

  <div class="card shadow">
    <div class="card-body">
      <form action="{{ route('admin.mou.update', $mou) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="form-group">
          <label>Judul <span class="text-danger">*</span></label>
          <input type="text" name="title" value="{{ old('title', $mou->title) }}" class="form-control @error('title') is-invalid @enderror" required>
          @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $mou->description) }}</textarea>
          @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label>File PDF (opsional)</label>
          <input type="file" name="file" accept="application/pdf" class="form-control-file @error('file') is-invalid @enderror">
          <small class="text-muted d-block">Biarkan kosong jika tidak ingin mengganti. Saat ini: 
            @if($mou->file_name)
              <code>{{ $mou->file_name }}</code>
            @else
              <em>belum ada nama file</em>
            @endif
            
            <a href="{{ route('admin.mou.view', $mou) }}" target="_blank">Lihat</a> /
            <a href="{{ route('admin.mou.download', $mou) }}">Download</a>
          </small>
          @error('file') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary"><i class="fas fa-save mr-1"></i> Update</button>
      </form>
    </div>
  </div>
</div>
@endsection
