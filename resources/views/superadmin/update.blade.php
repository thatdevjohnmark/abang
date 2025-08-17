
@extends('layouts.sidebar')

@section('title', 'Update Profile')

@section('content')
<div class="container mt-4">
    <h2>Update Profile</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('superadmin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
        </div>
        <div class="mb-3">
            <label>New Password <small>(leave blank to keep current)</small></label>
            <input type="password" name="password" class="form-control" autocomplete="new-password">
        </div>
        <div class="mb-3">
            <label>Profile Picture</label><br>
            <img src="{{ $admin->profile_picture ? asset('storage/' . $admin->profile_picture) : asset('assets/default-profile.png') }}"
                 alt="Profile" class="rounded-circle mb-2" width="80" height="80">
            <input type="file" name="profile_picture" class="form-control mt-2">
        </div>
        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
</div>
@endsection