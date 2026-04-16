@extends('layouts.app')
@section('title', '500 — Server Error')
@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold text-danger">500</h1>
    <h3>Server Error</h3>
    <p class="text-muted">Something went wrong on our end. We're working on it.</p>
    <a href="{{ route('home') }}" class="btn btn-warning px-4 mt-2">Go Home</a>
</div>
@endsection
