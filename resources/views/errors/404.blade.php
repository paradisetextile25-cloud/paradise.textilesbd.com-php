@extends('layouts.app')
@section('title', '404 — Page Not Found')
@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold text-warning">404</h1>
    <h3>Page Not Found</h3>
    <p class="text-muted">The page you're looking for doesn't exist or has been moved.</p>
    <a href="{{ route('home') }}" class="btn btn-warning px-4 mt-2">Go Home</a>
    <a href="{{ route('products.index') }}" class="btn btn-outline-dark px-4 mt-2 ms-2">Browse Products</a>
</div>
@endsection
