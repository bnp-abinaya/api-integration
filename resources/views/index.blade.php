@extends('layouts.default')

@section('title', 'Home')
@section('metaDescription', '')
@section('metaKeyWord', '')

@section('content')
<div class="container mt-5">
    <div class="text-center">
        <h1 class="mb-4">Store</h1>

        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('yoodedev.orders') }}" class="btn btn-outline-dark btn-lg">
                Yoode App Dev
            </a>
            <a href="{{ route('yoode.orders') }}" class="btn btn-outline-dark btn-lg">
                Yoode Merchandise
            </a>
        </div>
    </div>
</div>
@endsection
