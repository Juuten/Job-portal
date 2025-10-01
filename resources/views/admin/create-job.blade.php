@extends('layouts.app')

@section('title', 'Tambah Pekerjaan - Job Portal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Tambah Pekerjaan</h2>
    <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('admin.jobs.store') }}" class="card p-4 shadow-sm">
    @csrf
    <div class="mb-3">
        <label for="title" class="form-label">Judul Pekerjaan</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi Pekerjaan</label>
        <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label for="company" class="form-label">Perusahaan</label>
        <input type="text" name="company" class="form-control" value="{{ old('company') }}" required>
    </div>
    <div class="mb-3">
        <label for="location" class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" value="{{ old('location') }}" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Tambah Pekerjaan</button>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
</form>
@endsection
