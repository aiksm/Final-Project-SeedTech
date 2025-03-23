@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset("/assets/css/mypage.edit.css") }}">



<div class="container">
    <h1>Edit Profile</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('mypage.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">User Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" placeholder="New Password (optional)">
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmed Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <div class="mb-3">
            <label for="avatar" class="form-label">Photo</label>
            <input type="file" name="avatar" class="form-control">
        </div>

        <div id="Renew-btn">
        <button type="submit" class="btn btn-success">Renew</button>
        </div>
    </form>
    <br>

    <div id="Delete-btn">
    <form action="{{ route('account.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete Account</button>
    </div>
    </form>
    
</div>
@endsection

@section('footer')
    @include('layouts.footer')
@endsection