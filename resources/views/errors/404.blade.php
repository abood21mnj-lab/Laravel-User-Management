
@extends('layouts.app')

@section('title', 'User Not Found')

@section('content')

<div class="form-card text-center">
    <h1>404</h1>
    <h2>Page Not Found</h2>

    <p>The requested user does not exist or has been deleted.</p>

    <a href="{{ route('users.index') }}"
       class="btn btn-primary">
        Back to Users
    </a>
</div>

@endsection
