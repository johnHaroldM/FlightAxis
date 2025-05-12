@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create New Role</h1>

    <form method="POST" action="{{ route('roles.store') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Role Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Role name">
        </div>

        <h5 class="mt-4">Assign Permissions:</h5>
        @foreach($permissions as $permission)
            <div class="form-check mb-2">
                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="form-check-input" id="perm_{{ $permission->id }}">
                <label class="form-check-label" for="perm_{{ $permission->id }}">
                    <strong>{{ $permission->name }}</strong>
                    <br>
                    <small class="text-muted">{{ $permission->description }}</small>
                </label>
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary mt-3">Save</button>
    </form>
</div>
@endsection


