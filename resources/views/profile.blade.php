@extends('layouts.app')
@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>
        <div class="py-3 px-4 bg-light rounded-3 border">
            <p class="mb-1"><strong>Nama:</strong> {{ Auth::user()->name }}</p>
            <p class="mb-0"><strong>Email:</strong> {{ Auth::user()->email }}</p>
        </div>
    </div>
@endsection
