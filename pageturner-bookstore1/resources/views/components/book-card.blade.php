@props(['book'])

<div class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
    <!-- Book Cover -->
    <div class="relative h-64 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center overflow-hidden">
        @if($book->cover_image)
            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                 alt="{{ $book->title }}" 
                 class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-300">
        @else
            <svg class="h-24 w-24 text-indigo-300 group-hover:text-indigo-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
        @endif
        
        <!-- Quick View Badge -->
        <div class="absolute top-3 right-3">
            @if($book->stock_quantity > 0)
                <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">In Stock</span>
            @else
                <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">Out of Stock</span>
            @endif
        </div>
    </div>

    <!-- Book Details -->
    <div class="p-5">
        <!-- Category Badge -->
        <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-2">
            {{ $book->category->name }}
        </span>

        <h3 class="font-bold text-lg text-gray-800 truncate group-hover:text-indigo-600 transition">
            {{ $book->title }}
        </h3>
        <p class="text-gray-500 text-sm mb-3">by {{ $book->author }}</p>

        <!-- Rating -->
        <div class="flex items-center mb-3">
            @for($i = 1; $i <= 5; $i++)
                @if($i <= round($book->average_rating))
                    <svg class="h-4 w-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                @else
                    <svg class="h-4 w-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                @endif
            @endfor
            <span class="ml-2 text-sm text-gray-500">({{ $book->reviews->count() }})</span>
        </div>

        <!-- Price -->
        <div class="flex items-center justify-between mb-4">
            <span class="text-2xl font-bold text-indigo-600">${{ number_format($book->price, 2) }}</span>
        </div>

        <!-- View Button -->
        <a href="{{ route('books.show', $book) }}" 
           class="block w-full text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md hover:shadow-lg">
            View Details
            <svg class="w-4 h-4 inline-block ml-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>
</div>