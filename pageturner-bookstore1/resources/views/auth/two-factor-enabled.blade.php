@extends('layouts.app')

@section('title', 'Two-Factor Authentication - PageTurner')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="flex items-center mb-6">
                <div class="bg-green-100 rounded-full p-3 mr-4">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Two-Factor Authentication</h1>
                    <p class="text-green-600 font-medium">✓ Enabled</p>
                </div>
            </div>

            {{-- Show new recovery codes if just enabled --}}
            @if(session('recovery_codes'))
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 mb-6">
                    <h2 class="text-xl font-bold text-yellow-900 mb-3">⚠️ Save Your Recovery Codes</h2>
                    <p class="text-yellow-800 mb-4">
                        Store these recovery codes in a safe place. You can use them to access your account if you lose your phone.
                    </p>
                    
                    <div class="bg-white p-4 rounded-lg">
                        <div class="grid grid-cols-2 gap-2">
                            @foreach(session('recovery_codes') as $code)
                                <code class="bg-gray-100 px-3 py-2 rounded font-mono text-sm">{{ $code }}</code>
                            @endforeach
                        </div>
                    </div>

                    <button onclick="window.print()" class="mt-4 bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                        <svg class="w-5 h-5 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd"/>
                        </svg>
                        Print Recovery Codes
                    </button>
                </div>
            @endif

            {{-- Recovery Codes Section --}}
            <div class="mb-6">
                <h2 class="text-xl font-bold mb-3">Recovery Codes</h2>
                <p class="text-gray-700 mb-4">
                    You have <strong>{{ count($recoveryCodes) }}</strong> recovery codes remaining.
                </p>

                <details class="bg-gray-50 p-4 rounded-lg">
                    <summary class="cursor-pointer font-semibold text-indigo-600 hover:text-indigo-800">
                        Show Recovery Codes
                    </summary>
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        @foreach($recoveryCodes as $code)
                            <code class="bg-white px-3 py-2 rounded border font-mono text-sm">{{ $code }}</code>
                        @endforeach
                    </div>
                </details>

                <form action="{{ route('two-factor.regenerate') }}" method="POST" class="mt-4" onsubmit="return confirm('This will invalidate all existing recovery codes. Continue?')">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password to Regenerate:</label>
                        <input type="password" 
                               name="password" 
                               required
                               placeholder="Enter your password"
                               class="max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Regenerate Recovery Codes
                    </button>
                </form>
            </div>

            {{-- Disable 2FA --}}
            <div class="border-t pt-6">
                <h2 class="text-xl font-bold mb-3 text-red-600">Disable Two-Factor Authentication</h2>
                <p class="text-gray-700 mb-4">
                    This will remove the extra security layer from your account.
                </p>

                <form action="{{ route('two-factor.disable') }}" method="POST" onsubmit="return confirm('Are you sure you want to disable 2FA?')">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password:</label>
                        <input type="password" 
                               name="password" 
                               required
                               placeholder="Enter your password"
                               class="max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        Disable 2FA
                    </button>
                </form>
            </div>

            <div class="mt-6">
                <a href="{{ route('profile.edit') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                    ← Back to Profile
                </a>
            </div>
        </div>
    </div>
@endsection