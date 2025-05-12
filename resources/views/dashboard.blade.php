@extends('layouts.app')

@section('content')
    @viteReactRefresh
    @vite(['resources/js/app.js'])
    <div id="invoice-dashboard" 
     data-is-admin="{{ Auth::user() && Auth::user()->role_id == 1 ? 'true' : 'false' }}">
</div>
@endsection
