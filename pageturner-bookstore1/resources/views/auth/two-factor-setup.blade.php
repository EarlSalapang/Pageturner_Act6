@extends('layouts.app')

@section('title', 'Enable Two-Factor Authentication - PageTurner')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Enable Two-Factor Authentication</h1>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                <p class="text-blue-800">
                    Two-factor authentication adds an extra layer of security to your account.
                </p>
            </div>

            <form action="{{ route('two-factor.enable') }}" method="POST">
                @csrf

                <input type="hidden" name="secret" value="{{ $secret }}">

                {{-- Step 1: Install App --}}
                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-3">Step 1: Install Authenticator App</h2>
                    <p class="text-gray-700 mb-3">
                        Download and install one of these authenticator apps on your phone:
                    </p>
                    <ul class="list-disc list-inside space-y-2 text-gray-700">
                        <li><strong>Google Authenticator</strong> (iOS / Android)</li>
                        <li><strong>Microsoft Authenticator</strong> (iOS / Android)</li>
                        <li><strong>Authy</strong> (iOS / Android)</li>
                    </ul>
                </div>

                {{-- Step 2: Scan QR Code --}}
                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-3">Step 2: Scan QR Code</h2>
                    <p class="text-gray-700 mb-4">
                        Open your authenticator app and scan this QR code:
                    </p>
                    
                    <div class="bg-white p-6 rounded-lg border-2 border-gray-300 inline-block">
                        {!! $qrCodeSvg !!}
                    </div>

                    <div class="mt-4 bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Can't scan? Enter this code manually:</p>
                        <code class="bg-gray-200 px-3 py-2 rounded text-lg font-mono">{{ $secret }}</code>
                    </div>
                </div>

                {{-- Step 3: Verify --}}
                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-3">Step 3: Verify</h2>
                    <p class="text-gray-700 mb-3">
                        Enter the 6-digit code from your authenticator app:
                    </p>
                    
                    <input type="text" 
                           name="code" 
                           maxlength="6"
                           placeholder="000000"
                           required
                           autofocus
                           class="w-full max-w-xs px-4 py-3 text-center text-2xl font-mono border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('code') border-red-500 @enderror">
                    
                    @error('code')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex gap-4">
                    <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-bold hover:from-indigo-700 hover:to-purple-700 transition">
                        Enable 2FA
                    </button>
                    <a href="{{ route('profile.edit') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection