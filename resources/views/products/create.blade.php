@extends('layouts.app')
@section('title', 'Add Product')

@section('content')
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
@csrf

    @php
        // Variables required by the _form partial
        $product = null; 
        $submitButtonText = 'Save Product';
    @endphp

    <!-- Include the reusable form partial -->
    @include('products._form', ['product' => $product, 'submitButtonText' => $submitButtonText])
</form>


@endsection