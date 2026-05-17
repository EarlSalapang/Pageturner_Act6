@extends('layouts.app')

@section('title', $category->name . ' - PageTurner')

@section('header')
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
            <p class="text-gray-600 mt-2">{{ $category->description }}</p>
        </div>
        @auth
            @if(auth()->user()->isAdmin())
                <div class="flex space-x-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" 
                       class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                        Edit Category
                    </a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" 
                          method="POST" 
                          onsubmit="return confirm('Delete this category and all its books?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                            Delete
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
@endsection

@section('content')
    @if($books->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($books as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $books->links() }}
        </div>
    @else
        <x-alert type="info">
            No books in this category yet.
        </x-alert>
    @endif
@endsection