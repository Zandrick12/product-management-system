@extends('layouts.app')
@section('title', 'Edit Product')

@section('content')

<div class="p-6">
<div class="bg-white p-6 rounded-xl shadow-lg">
<h2 class="text-2xl font-semibold mb-6 flex items-center text-gray-800">
<svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
Edit Product
</h2>

    {{-- The form submits to the update route, using PUT method spoofed by @method('PUT') --}}
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @php
            // Variables required by the _form partial
            $submitButtonText = 'Update Product';
        @endphp

        {{-- Include the reusable form partial. The $product variable is automatically available. --}}
        @include('products._form', ['product' => $product, 'submitButtonText' => $submitButtonText])

        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('products.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg shadow hover:bg-gray-300 transition duration-150">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition duration-150">
                Update Product
            </button>
        </div>
    </form>
</div>


</div>
@endsection