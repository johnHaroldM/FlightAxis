@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Roles Management</h1>

    <a href="{{ route('roles.create') }}" class="btn btn-primary mb-3">Create New Role</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Role Name</th>
                <th>Permissions</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>
                        @foreach ($role->permissions as $permission)
                            <div class="mb-1">
                                <strong>{{ $permission->name }}</strong><br>
                                <small class="text-muted">{{ $permission->description }}</small>
                            </div>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this role?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No roles found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
