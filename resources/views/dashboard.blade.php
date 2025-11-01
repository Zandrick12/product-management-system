@extends('layouts.app')
@section('title', 'Dashboard Overview')

@section('content')
<div class="space-y-8 animate-fadeIn">
    <h1 class="text-3xl font-bold text-gray-800 border-b border-gray-200 pb-3 flex items-center gap-2">
        <i class="bi bi-speedometer2 text-indigo-600"></i> Dashboard Overview
    </h1>

    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Products -->
        <div class="bg-white hover:bg-indigo-50 transition-all duration-200 p-6 rounded-xl shadow-md border border-gray-200 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Products</p>
                <p class="text-4xl font-extrabold text-indigo-600 mt-1">{{ $totalProducts }}</p>
            </div>
            <div class="p-3 bg-indigo-100 rounded-full text-indigo-600">
                <i class="bi bi-box-seam text-3xl"></i>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="bg-white hover:bg-yellow-50 transition-all duration-200 p-6 rounded-xl shadow-md border border-gray-200 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Low Stock</p>
                <p class="text-4xl font-extrabold text-yellow-500 mt-1">{{ $lowStockCount }}</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full text-yellow-500">
                <i class="bi bi-exclamation-triangle text-3xl"></i>
            </div>
        </div>

        <!-- Orders Today -->
        <div class="bg-white hover:bg-green-50 transition-all duration-200 p-6 rounded-xl shadow-md border border-gray-200 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Orders Today</p>
                <p class="text-4xl font-extrabold text-green-500 mt-1">{{ $ordersToday }}</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full text-green-500">
                <i class="bi bi-cart-check text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center gap-2">
            <i class="bi bi-clock-history text-indigo-600"></i> Recent Activity
        </h2>

        <div class="overflow-x-auto rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-800">
                    @forelse ($recentActivity as $activity)
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-medium flex items-center gap-2">
                                <i class="bi bi-cube text-indigo-500"></i> {{ $activity->product_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($activity->action === 'Added')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                                        <i class="bi bi-plus-circle me-1"></i> Added
                                    </span>
                                @elseif ($activity->action === 'Edited')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700">
                                        <i class="bi bi-pencil-square me-1"></i> Edited
                                    </span>
                                @elseif ($activity->action === 'Deleted')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                                        <i class="bi bi-trash me-1"></i> Deleted
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                                        <i class="bi bi-question-circle me-1"></i> Unknown
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $activity->date }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-400 italic">
                                No recent activity recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 0.4s ease-in-out;
}
</style>
@endsection