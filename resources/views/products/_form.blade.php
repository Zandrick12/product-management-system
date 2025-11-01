@props(['product' => null, 'submitButtonText' => 'Save'])

<div class="bg-white shadow-xl rounded-2xl p-8 max-w-5xl mx-auto border border-gray-200">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24"
        stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    {{ $product ? 'Edit Product: ' . ucfirst($product->name) : 'Add New Product' }}
</h2>

    {{-- Row 1: Name and Price --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        {{-- Product Name --}}
        <div>
            <label for="name" class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-tag text-indigo-500"></i> Product Name
            </label>
            <input type="text" name="name" id="name" required
                value="{{ old('name', $product->name ?? '') }}"
                placeholder="Enter product name"
                class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 hover:border-indigo-400 transition @error('name') border-red-500 @enderror">
            @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Price --}}
        <div>
            <label for="price" class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-coins text-indigo-500"></i> Price (₱)
            </label>
            <input type="number" name="price" id="price" required min="0.01" step="0.01"
                value="{{ old('price', $product->price ?? '') }}"
                placeholder="Enter price"
                class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 hover:border-indigo-400 transition @error('price') border-red-500 @enderror">
            @error('price') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Row 2: Quantity and Category --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        {{-- Quantity --}}
        <div>
            <label for="quantity" class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-boxes text-indigo-500"></i> Quantity
            </label>
            <input type="number" name="quantity" id="quantity" required min="0"
                value="{{ old('quantity', $product->quantity ?? '') }}"
                placeholder="Enter stock quantity"
                class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 hover:border-indigo-400 transition @error('quantity') border-red-500 @enderror">
            @error('quantity') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Category --}}
        <div>
            <label for="category" class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-layer-group text-indigo-500"></i> Category
            </label>
            <select name="category" id="category"
                class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 hover:border-indigo-400 transition @error('category') border-red-500 @enderror">
                <option value="" disabled selected>Select Category</option>
                @php
                    $currentCategory = old('category', $product->category ?? '');
                    $categories = ['Food', 'Drinks', 'Snacks', 'Desserts', 'Other'];
                @endphp
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ $currentCategory == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
            @error('category') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Row 3: Description --}}
    <div class="mb-6">
        <label for="description" class="flex items-center gap-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-align-left text-indigo-500"></i> Description
        </label>
        <textarea name="description" id="description" rows="3"
            placeholder="Write a short description"
            class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 hover:border-indigo-400 transition @error('description') border-red-500 @enderror">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Row 4: Image Upload --}}
    <div class="mb-6">
        <label for="image" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-image text-indigo-500"></i> Product Image
        </label>
        <input type="file" name="image" id="image"
            class="block w-full text-sm text-gray-500
            file:mr-4 file:py-2 file:px-4
            file:rounded-full file:border-0
            file:text-sm file:font-semibold
            file:bg-indigo-50 file:text-indigo-700
            hover:file:bg-indigo-100 transition duration-150 @error('image') border-red-500 @enderror">
        @error('image') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror

        {{-- Show current image (edit mode only) --}}
        @if ($product && $product->image)
            <div class="mt-4">
                <p class="text-sm font-medium text-gray-700">Current Image:</p>
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                    class="mt-2 w-32 h-32 object-cover rounded-lg shadow-md border border-gray-200">
            </div>
        @endif
    </div>

    {{-- Row 5: Status --}}
    <div class="mb-8">
        <label for="status" class="flex items-center gap-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-info-circle text-indigo-500"></i> Status
        </label>
        <select name="status" id="status" required
            class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 hover:border-indigo-400 transition @error('status') border-red-500 @enderror">
            @php
                $currentStatus = old('status', $product->status ?? 'In Stock');
                $statuses = ['In Stock', 'Low Stock', 'Out of Stock'];
            @endphp
            @foreach($statuses as $status)
                <option value="{{ $status }}" {{ $currentStatus == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Submit Button --}}
    <div class="text-right">
        <button type="submit"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg shadow-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
            <i class="fas fa-save"></i> {{ $submitButtonText }}
        </button>
    </div>
</div>

{{-- Font Awesome Icons --}}
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>