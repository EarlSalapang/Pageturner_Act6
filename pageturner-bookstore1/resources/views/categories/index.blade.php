@extends('layouts.app')

@section('title', 'Categories - PageTurner')

@section('header')
    <h1 class="text-3xl font-bold text-gray-900">Book Categories</h1>
@endsection

@section('content')
    @auth
        @if(auth()->user()->isAdmin())
            <div class="mb-6">
                <a href="{{ route('admin.categories.create') }}" 
                   class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                    Add New Category
                </a>
            </div>
        @endif
    @endauth

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $category->name }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($category->description, 100) }}</p>
                <p class="text-indigo-600 font-medium mb-4">{{ $category->books_count }} books</p>
                
                <div class="flex space-x-2">
                    <a href="{{ route('categories.show', $category) }}" 
                       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition flex-1 text-center">
                        View Books
                    </a>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                                Edit
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $categories->links() }}
    </div>
@endsection