@extends('layouts.admin.app')

@section('content')
<div class="max-w-full mx-auto mt-10">
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h2 class="mb-4 text-2xl font-semibold text-gray-800">Assign Permissions to Role: {{ $role->name }}</h2>

        <!-- Success Message -->
        @if (session('success'))
        <div class="relative px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        <!-- Livewire Component for Permission Sync -->
        <livewire:role-permission-sync-block :roleId="$role->id" />
    </div>
</div>
@endsection
