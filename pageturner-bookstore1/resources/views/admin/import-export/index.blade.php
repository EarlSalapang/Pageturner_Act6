@extends('layouts.app')

@section('title', 'Import/Export - PageTurner Admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Data Import/Export</h1>
        <p class="text-gray-600 mt-2">Bulk operations for books, orders, and users</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Import Section --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                Import Books
            </h2>

            <form action="{{ route('admin.import.books') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Upload Excel/CSV File
                    </label>
                    <input type="file" 
                           name="file" 
                           accept=".xlsx,.xls,.csv"
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <p class="text-xs text-gray-500 mt-1">
                        Supported formats: XLSX, XLS, CSV (Max: 10MB)
                    </p>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition">
                        <svg class="w-5 h-5 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Import Books
                    </button>
                    
                    <a href="{{ route('admin.import.template') }}" class="bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300 transition">
                        <svg class="w-5 h-5 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                        Template
                    </a>
                </div>
            </form>

            <div class="mt-4 bg-blue-50 border-l-4 border-blue-500 p-3">
                <p class="text-sm text-blue-800">
                    <strong>Required columns:</strong> isbn, title, author, category, price, stock_quantity, description
                </p>
            </div>
        </div>

        {{-- Export Section --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
                Export Books
            </h2>

            <form action="{{ route('admin.export.books') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Filter by Category
                    </label>
                    <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Min Price
                        </label>
                        <input type="number" 
                               name="min_price" 
                               step="0.01"
                               placeholder="0.00"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Max Price
                        </label>
                        <input type="number" 
                               name="max_price" 
                               step="0.01"
                               placeholder="999.99"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Export Format
                    </label>
                    <select name="format" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="xlsx">Excel (XLSX)</option>
                        <option value="csv">CSV</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-5 h-5 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                    Export Books
                </button>
            </form>
        </div>
    </div>

    {{-- Recent Import/Export Logs --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Import Logs --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold mb-4">Recent Imports</h3>
            <div class="space-y-3">
                @forelse($importLogs as $log)
                    <div class="border-b pb-3 last:border-b-0">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-medium text-gray-800">{{ $log->filename }}</span>
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $log->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $log->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $log->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">
                            Success: {{ $log->successful_rows }} | Failed: {{ $log->failed_rows }}
                        </p>
                        <p class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No imports yet</p>
                @endforelse
            </div>
        </div>

        {{-- Export Logs --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold mb-4">Recent Exports</h3>
            <div class="space-y-3">
                @forelse($exportLogs as $log)
                    <div class="border-b pb-3 last:border-b-0">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-medium text-gray-800">{{ ucfirst($log->type) }} ({{ strtoupper($log->format) }})</span>
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $log->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $log->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">Rows: {{ $log->total_rows }}</p>
                        <p class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No exports yet</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection