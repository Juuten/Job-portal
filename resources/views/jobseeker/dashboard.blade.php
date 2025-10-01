@extends('layouts.app')

@section('title', 'Dashboard Jobseeker - Job Portal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Dashboard Jobseeker</h2>
    <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('jobseeker.profile') }}" class="btn btn-info">Lihat Profil</a>
    </div>
    <div>
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<h3>Daftar Pekerjaan</h3>
<div class="row">
    @foreach ($jobs as $job)
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $job->title }}</h5>
                    <p class="card-text">{{ Str::limit($job->description, 100) }}</p>
                    <p class="mb-1"><strong>Perusahaan:</strong> {{ $job->company }}</p>
                    <p class="mb-3"><strong>Lokasi:</strong> {{ $job->location }}</p>
                    <a href="{{ route('jobseeker.apply', $job) }}" class="btn btn-primary">Lamar Pekerjaan</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
