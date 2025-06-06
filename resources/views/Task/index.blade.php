@extends('layouts.app')

@section('content')


   @viteReactRefresh
@vite(['resources/js/app.js'])

<div id="invoice-dashboard" data-is-admin="false"></div>

</div>
<style>
.avatar-circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
</style>
@endsection