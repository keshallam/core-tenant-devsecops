@php
    $isAdmin = auth()->user()->role === 'admin';
    $layout  = $isAdmin ? 'layouts.app' : 'layouts.user';
@endphp

@extends($layout)

@section('title', 'Dashboard')
@section('content')

@if($isAdmin)
    @include('dashboard.partials.admin-dashboard')
@else
    @include('dashboard.partials.user-dashboard')
@endif

@endsection