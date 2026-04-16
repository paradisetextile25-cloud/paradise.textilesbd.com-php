@extends('layouts.app')
@section('title', '403 — Access Denied')
@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold text-warning">403</h1>
    <h3>Access Denied</h3>
    <p class="text-muted">You don't have permission to view this page.</p>
    <a href="{{ route('home') }}" class="btn btn-warning px-4 mt-2">Go Home</a>
</div>
@endsection
