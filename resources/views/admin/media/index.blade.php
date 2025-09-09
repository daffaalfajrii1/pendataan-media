@extends('layouts.admin') {{-- Sesuaikan dengan layout SB Admin kamu --}}

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Data Media</h1>

    {{-- Alert sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('media.create') }}" class="btn btn-primary mb-3">+ Tambah Media</a>
    {{-- Filter bar --}}
    <form method="GET" action="{{ route('media.index') }}" class="mb-3">
    <div class="form-row">
        <div class="col-md-4 mb-2">
        <input type="text" name="q" value="{{ $q ?? request('q') }}" class="form-control"
                placeholder="Cari nama media / pimpinan / wartawan / alamat">
        </div>
        <div class="col-md-3 mb-2">
        <select name="status" class="form-control">
            <option value="">Semua Status Verifikasi</option>
            <option value="verified"   {{ (request('status')==='verified') ? 'selected' : '' }}>Terverifikasi</option>
            <option value="unverified" {{ (request('status')==='unverified') ? 'selected' : '' }}>Belum Terverifikasi</option>
        </select>
        </div>
        <div class="col-md-3 mb-2">
        <button class="btn btn-primary"><i class="fas fa-filter mr-1"></i> Filter</button>
        <a href="{{ route('media.index') }}" class="btn btn-light">Reset</a>
        </div>
    </div>
    </form>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Media</th>
                            <th>Terverifikasi Dewan Redaksi</th>
                            <th>Nama Pimpinan Media</th>
                            <th>Pimpinan Media Tersertifikasi</th>
                            <th>Nama Wartawan</th>
                            <th>Status Verifikasi</th>
                            <th>Sertifikat PDF</th>
                            <th>Alamat Media</th>
                            <th>Link Media</th>
                            <th>Logo Media</th>
                            <th>Naungan PT</th>
                            <th>Direktur</th>
                            <th>Masa MOU</th>
                            <th style="width:160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($media as $m)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $m->nama }}</td>
                            <td>{{ $m->terverifikasi_dewan_redaksi }}</td>
                            <td>{{ $m->nama_pimpinan_media }}</td>
                            <td>{{ $m->pimpinan_media_tersertifikasi }}</td>
                            <td>{{ $m->nama_wartawan }}</td>
                            <td>
                            @php
                                $redaksi  = strtolower($m->terverifikasi_dewan_redaksi ?? '') === 'ya';
                                $pimpinan = strtolower($m->pimpinan_media_tersertifikasi ?? '') === 'ya';
                                $isVerified = $redaksi && $pimpinan;
                            @endphp

                            @if($isVerified)
                                <span class="badge badge-success">Verified</span>
                            @else
                                <span class="badge badge-danger">Unverified</span>
                            @endif
                            </td>
                            {{-- Sertifikat --}}
                            <td>
                                @if($m->sertifikat_pdf)
                                    <div class="d-flex flex-column gap-1">
                                        <a href="{{ route('media.sertifikat.view', $m) }}"
                                        class="btn btn-outline-primary btn-sm"
                                        target="_blank" rel="noopener">
                                        Lihat PDF
                                        </a>
                                        <a href="{{ route('media.sertifikat.download', $m) }}"
                                        class="btn btn-outline-secondary btn-sm">
                                        Download
                                        </a>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>{{ $m->alamat_media }}</td>
                            <td>
                                @if($m->link_media)
                                    <a href="{{ $m->link_media }}" target="_blank" rel="noopener">Kunjungi</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($m->logo_media)
                                    <img src="{{ asset('storage/' . $m->logo_media) }}" alt="Logo" width="50" class="img-thumbnail">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $m->naungan_pt ?? '-' }}</td>
                            <td>{{ $m->direktur ?? '-' }}</td>
                            <td>
                            @if($m->mou_start || $m->mou_end)
                                {{ optional($m->mou_start)->format('d M Y') ?? '—' }} &ndash;
                                {{ optional($m->mou_end)->format('d M Y') ?? '—' }}
                            @else
                                -
                            @endif
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('media.show', $m) }}" class="btn btn-info btn-sm mb-1 mr-1">Detail</a>
                                    <a href="{{ route('media.edit', $m) }}" class="btn btn-warning btn-sm mb-1 mr-1">Edit</a>
                                    <form action="{{ route('media.destroy', $m) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm mb-1">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
