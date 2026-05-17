@extends('layouts.app')

@section('title', '2FA Verification - PageTurner')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-6">
                <div class="inline-block bg-indigo-100 rounded-full p-4 mb-4">
                    <svg class="w-12 h-12 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 8a6 6 0 01-7.743 5.743L10 14l-1 1-1 1H6v2H2v-4l4.257-4.257A6 6 0 1118 8zm-6-4a1 1 0 100 2 2 2 0 012 2 1 1 0 102 0 4 4 0 00-4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Two-Factor Authentication</h1>
                <p class="text-gray-600 mt-2">Enter the 6-digit code from your authenticator app</p>
            </div>

            <form action="{{ route('two-factor.verify') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <input type="text" 
                           name="code" 
                           maxlength="6"
                           placeholder="000000"
                           required
                           autofocus
                           autocomplete="off"
                           class="w-full px-4 py-4 text-center text-3xl font-mono border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('code') border-red-500 @enderror">
                    
                    @error('code')
                        <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-bold hover:from-indigo-700 hover:to-purple-700 transition">
                    Verify
                </button>
            </form>

            <div class="mt-6 text-center">
                <details class="text-sm">
                    <summary class="cursor-pointer text-indigo-600 hover:text-indigo-800 font-medium">
                        Lost your device?
                    </summary>
                    <p class="mt-3 text-gray-600">
                        Use one of your recovery codes instead of the 6-digit code.
                    </p>
                </details>
            </div>

            <div class="mt-4 text-center">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-gray-800 text-sm">
                        ← Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection