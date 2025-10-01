@extends('layouts.app')

@section('title', 'Dashboard Admin - Job Portal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Dashboard Admin</h2>
    <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
</div>

<div class="mb-3">
    <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">Tambah Pekerjaan</a>
</div>

<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm mb-4">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="adminNavbar">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="btn btn-outline-danger ms-lg-3" href="{{ route('logout') }}">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title">Daftar Pekerjaan</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul Pekerjaan</th>
                        <th>Deskripsi</th>
                        <th>Perusahaan</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jobs as $job)
                        <tr>
                            <td>{{ $job->id }}</td>
                            <td>{{ $job->title }}</td>
                            <td>{{ Str::limit($job->description, 50) }}</td>
                            <td>{{ $job->company }}</td>
                            <td>{{ $job->location }}</td>
                            <td>
                                <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('admin.jobs.delete', $job) }}" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
