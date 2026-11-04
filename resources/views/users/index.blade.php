
@extends('layouts.app')

@section('title', 'Users List')

@section('content')

<div class="page-header">
    <h1>Users Management</h1>
</div>

<form method="GET" action="{{ route('users.index') }}" class="filter-form" data-auto-filter>

    <input
        type="text"
        name="search"
        placeholder="Search by name or email..."
        aria-label="Search users by name or email"
        autocomplete="off"
        value="{{ $search }}"
    >

    <select name="status">
        <option value="all" @selected($status === 'all')>All Users</option>
        <option value="active" @selected($status === 'active')>Active</option>
        <option value="banned" @selected($status === 'banned')>Banned</option>
    </select>

    <select name="per_page">
        @foreach([10, 20, 50] as $number)
            <option value="{{ $number }}"
                @selected($perPage === $number)>
                {{ $number }} per page
            </option>
        @endforeach
    </select>

    <a href="{{ route('users.index') }}" class="btn btn-secondary">
        Reset
    </a>

</form>

<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>

                <td>
                    <span class="badge-status {{ $user->status }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </td>

                <td class="actions">
                    <a href="{{ route('users.show', $user) }}"
                       class="btn btn-info">View</a>

                    <a href="{{ route('users.edit', $user) }}"
                       class="btn btn-warning">Edit</a>

                    <form action="{{ route('users.destroy', $user) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this user?')">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="empty">
                    No users found.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

<div class="pagination">
    @if($users->hasPages())
        <div class="pagination-controls">
            @if($users->onFirstPage())
                <span class="pagination-button disabled">Previous</span>
            @else
                <a href="{{ $users->previousPageUrl() }}" class="pagination-button">
                    Previous
                </a>
            @endif

            @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="pagination-button">
                    Next
                </a>
            @else
                <span class="pagination-button disabled">Next</span>
            @endif
        </div>
    @endif
</div>

@endsection
