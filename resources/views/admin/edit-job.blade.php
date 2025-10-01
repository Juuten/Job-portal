@extends('layouts.app')

@section('title', 'Edit Pekerjaan - Job Portal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Edit Pekerjaan</h2>
    <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('admin.jobs.update', $job) }}" class="card p-4 shadow-sm">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="title" class="form-label">Judul Pekerjaan</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $job->title) }}" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi Pekerjaan</label>
        <textarea name="description" class="form-control" rows="5" required>{{ old('description', $job->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label for="company" class="form-label">Perusahaan</label>
        <input type="text" name="company" class="form-control" value="{{ old('company', $job->company) }}" required>
    </div>
    <div class="mb-3">
        <label for="location" class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $job->location) }}" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Perbarui Pekerjaan</button>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
</form>
@endsection
