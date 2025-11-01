@extends('layouts.app')
@section('title', 'Product Details: ' . $product->name)

@section('content')
<div class="flex justify-between items-center mb-6">
<h1 class="text-3xl font-extrabold text-gray-800">{{ $product->name }} Details</h1>

    <!-- Back Button -->
    <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none transition duration-150 ease-in-out">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Back to Inventory
    </a>
</div>

<!-- Product Details Card -->
<div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
    <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-gray-200">
        
        <!-- Image Section (Col 1) -->
        <div class="p-8 flex justify-center items-start bg-gray-50">
            <div class="w-full max-w-xs rounded-xl overflow-hidden shadow-lg border border-gray-200">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Image of {{ $product->name }}" class="object-cover w-full h-auto" onerror="this.onerror=null;this.src='https://placehold.co/400x300/e5e7eb/4b5563?text=Image+Error';">
                @else
                    <div class="p-12 text-center text-gray-500 text-sm font-medium bg-gray-200">No Image Available</div>
                @endif
            </div>
        </div>
        
        <!-- Details Section (Col 2 & 3) -->
        <div class="md:col-span-2 p-8">
            <dl class="divide-y divide-gray-200">
                
                <!-- Row: Name and Price -->
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Product Name</dt>
                    <dd class="mt-1 text-lg font-bold text-gray-900 sm:mt-0 sm:col-span-2">{{ $product->name }}</dd>
                </div>
                
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Price (₱)</dt>
                    <dd class="mt-1 text-lg font-semibold text-green-600 sm:mt-0 sm:col-span-2">₱{{ number_format($product->price, 2) }}</dd>
                </div>

                <!-- Row: Quantity and Category -->
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Quantity in Stock</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $product->quantity }}</dd>
                </div>
                
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Category</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $product->category ?? 'Uncategorized' }}</dd>
                </div>

                <!-- Row: Status -->
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($product->status == 'In Stock') bg-green-100 text-green-800
                            @elseif($product->status == 'Low Stock') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ $product->status }}
                        </span>
                    </dd>
                </div>

                <!-- Row: Description -->
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 prose max-w-none">
                        {{ $product->description ?? 'No description provided.' }}
                    </dd>
                </div>

            </dl>
            
            <!-- Action Buttons at bottom -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex space-x-3">
                <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Product
                </a>
                
                <!-- Delete Form (using POST method as required by RESTful routing) -->
                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $product->name }}?');" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
        
    </div>
</div>


@endsection