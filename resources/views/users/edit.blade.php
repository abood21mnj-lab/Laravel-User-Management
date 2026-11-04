
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<div class="form-card">
    <h1>Edit User</h1>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}">
            @error('name')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}">
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $user->phone) }}">
            @error('phone')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>New Password (Optional)</label>
            <input type="password" name="password"
                   placeholder="Leave empty to keep current password">
            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-primary">Save Changes</button>

        <a href="{{ route('users.show', $user) }}"
           class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection
