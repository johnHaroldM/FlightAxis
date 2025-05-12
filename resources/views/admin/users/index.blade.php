@extends('layouts.app')

@section('content')
@foreach($users as $user)
    <form method="POST" action="{{ route('users.updateRole', $user->id) }}">
        @csrf
        <span>{{ $user->name }}</span>
        <select name="role_id">
            @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Update</button>
    </form>
@endforeach
@endsection