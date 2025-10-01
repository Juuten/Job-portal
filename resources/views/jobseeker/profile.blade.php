@extends('layouts.app')

@section('title', 'Profil Jobseeker - Job Portal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Profil Jobseeker</h2>
    <button class="btn btn-secondary theme-toggle" onclick="toggleTheme()">🌓</button>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('jobseeker.dashboard') }}" class="btn btn-info me-2">Dashboard</a>
    </div>
    <div>
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>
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

<form method="POST" action="{{ route('jobseeker.profile.update') }}" class="card p-4 shadow-sm">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Nomor Telepon</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
    </div>
    <div class="mb-3">
        <label for="address" class="form-label">Alamat</label>
        <textarea name="address" class="form-control" rows="4" required>{{ old('address', $user->address) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary w-100">Perbarui Profil</button>
</form>
@endsection
