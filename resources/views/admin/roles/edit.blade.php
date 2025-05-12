@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Role: {{ $role->name }}</h2>

    <form method="POST" action="{{ route('roles.update', $role->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Role Name:</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $role->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Permissions:</label><br>
            @foreach($permissions as $permission)
                <div class="form-check">
                    <input 
                        type="checkbox" 
                        name="permissions[]" 
                        value="{{ $permission->id }}" 
                        class="form-check-input"
                        id="perm{{ $permission->id }}"
                        {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="perm{{ $permission->id }}">
                        <strong>{{ $permission->name }}</strong> - {{ $permission->description }}
                    </label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Update Role</button>
    </form>
</div>
@endsection
