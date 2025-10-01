@extends('layouts.app')

@section('title', 'Lamar Pekerjaan - Job Portal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Lamar Pekerjaan</h2>
    <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h3>{{ $job->title }}</h3>
        <p><strong>Perusahaan:</strong> {{ $job->company }}</p>
        <p><strong>Lokasi:</strong> {{ $job->location }}</p>
        <p><strong>Deskripsi:</strong> {{ $job->description }}</p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('jobseeker.apply.submit', $job) }}" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf
    <div class="mb-3">
        <label for="cv" class="form-label">Upload CV (PDF, maksimal 5MB)</label>
        <input type="file" name="cv" accept="application/pdf" class="form-control" required>
        <div class="form-text">Hanya file PDF yang diperbolehkan dengan ukuran maksimal 5MB.</div>
    </div>
    <button type="submit" class="btn btn-primary w-100">Upload CV dan Lamar</button>
    <a href="{{ route('jobseeker.dashboard') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
</form>
@endsection
