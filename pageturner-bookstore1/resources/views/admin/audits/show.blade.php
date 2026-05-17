@extends('layouts.app')

@section('title', 'Audit Details - PageTurner Admin')

@section('content')
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Audit Log Details</h1>
                <p class="text-gray-600 mt-2">Audit ID: #{{ $audit->id }}</p>
            </div>
            <a href="{{ route('admin.audits.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                ← Back to Audit Logs
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Basic Info --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Basic Information</h2>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Event Type</p>
                        <span class="px-3 py-1 text-sm rounded-full
                            {{ $audit->event === 'created' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $audit->event === 'updated' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $audit->event === 'deleted' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($audit->event) }}
                        </span>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">User</p>
                        <p class="font-semibold text-gray-900">
                            {{ $audit->user ? $audit->user->name : 'System' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Model Type</p>
                        <p class="font-semibold text-gray-900">{{ class_basename($audit->auditable_type) }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Model ID</p>
                        <p class="font-semibold text-gray-900">#{{ $audit->auditable_id }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Timestamp</p>
                        <p class="font-semibold text-gray-900">{{ $audit->created_at->format('Y-m-d H:i:s') }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">IP Address</p>
                        <p class="font-semibold text-gray-900">{{ $audit->ip_address ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">User Agent</p>
                        <p class="text-xs text-gray-700 break-words">{{ $audit->user_agent ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Changes --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Changes</h2>

                @if($audit->event === 'created')
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                        <p class="text-green-800 font-semibold">New Record Created</p>
                    </div>
                    
                    <h3 class="font-semibold text-gray-800 mb-2">New Values:</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT) }}</pre>
                    </div>

                @elseif($audit->event === 'updated')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Old Values:</h3>
                            <div class="bg-red-50 rounded-lg p-4">
                                <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>

                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">New Values:</h3>
                            <div class="bg-green-50 rounded-lg p-4">
                                <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    </div>

                    {{-- Diff Visualization --}}
                    <div class="mt-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Changed Fields:</h3>
                        <div class="space-y-2">
                            @foreach($audit->new_values as $key => $value)
                                @if(isset($audit->old_values[$key]) && $audit->old_values[$key] != $value)
                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <p class="text-sm font-semibold text-gray-700">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                                        <div class="grid grid-cols-2 gap-3 mt-2">
                                            <div class="bg-red-100 px-3 py-2 rounded">
                                                <p class="text-xs text-red-600">Old:</p>
                                                <p class="text-sm text-red-900">{{ $audit->old_values[$key] }}</p>
                                            </div>
                                            <div class="bg-green-100 px-3 py-2 rounded">
                                                <p class="text-xs text-green-600">New:</p>
                                                <p class="text-sm text-green-900">{{ $value }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                @elseif($audit->event === 'deleted')
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                        <p class="text-red-800 font-semibold">Record Deleted</p>
                    </div>
                    
                    <h3 class="font-semibold text-gray-800 mb-2">Deleted Values:</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection