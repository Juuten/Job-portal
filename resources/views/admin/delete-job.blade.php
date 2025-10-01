@extends('layouts.app')

@section('title', 'Hapus Pekerjaan - Job Portal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Hapus Pekerjaan</h2>
    <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
</div>

<div class="card p-4 shadow-sm">
    <h5 class="card-title">Apakah Anda yakin ingin menghapus pekerjaan berikut?</h5>
    <p><strong>Judul:</strong> {{ $job->title }}</p>
    <p><strong>Deskripsi:</strong> {{ $job->description }}</p>
    <p><strong>Perusahaan:</strong> {{ $job->company }}</p>
    <p><strong>Lokasi:</strong> {{ $job->location }}</p>

    <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" class="mt-4">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus Pekerjaan</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection