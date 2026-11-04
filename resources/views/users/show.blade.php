
@extends('layouts.app')

@section('title', 'User Details')

@section('content')

<div class="form-card">
    <h1>User Details</h1>

    <p><strong>ID:</strong> {{ $user->id }}</p>
    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Phone:</strong> {{ $user->phone }}</p>
    <p>
        <strong>Status:</strong>
        <span class="badge-status {{ $user->status }}">
            {{ ucfirst($user->status) }}
        </span>
    </p>

    @if($user->status === 'banned')
        <p><strong>Ban Reason:</strong> {{ $user->ban_reason }}</p>
        <p><strong>Banned At:</strong> {{ $user->banned_at }}</p>

        <form method="POST" action="{{ route('users.unban', $user) }}">
            @csrf
            @method('PATCH')

            <button class="btn btn-success"
                    onclick="return confirm('Unban this user?')">
                Unban User
            </button>
        </form>
    @else
        <h3>Ban User</h3>

        <form method="POST" action="{{ route('users.ban', $user) }}">
            @csrf

            <div class="form-group">
                <label>Ban Reason</label>
                <textarea name="ban_reason" rows="4">{{ old('ban_reason') }}</textarea>

                @error('ban_reason')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to ban this user?')">
                Ban User
            </button>
        </form>
    @endif

    <hr>

    <a href="{{ route('users.edit', $user) }}"
       class="btn btn-warning">Edit</a>

    <a href="{{ route('users.index') }}"
       class="btn btn-secondary">Back to List</a>
</div>

@endsection
