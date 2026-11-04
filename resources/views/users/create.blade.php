
@extends('layouts.app')

@section('title', 'Create User')

@section('content')

<div class="form-card">
    <h1>Add New User</h1>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}">
            @error('name')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}">
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone"
                   value="{{ old('phone') }}">
            @error('phone')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password">
            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-primary">Create User</button>

        <a href="{{ route('users.index') }}"
           class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection
