@props(['type' => 'info', 'message' => ''])

@php
    // Define gradient classes based on the alert type
    $bgClasses = '';
    $btnClasses = '';
    if ($type === 'success') {
        $bgClasses = 'bg-gradient-to-r from-green-500 to-green-600';
        $btnClasses = 'text-green-400 focus:ring-green-400 hover:bg-green-400';
    } elseif ($type === 'error') {
        $bgClasses = 'bg-gradient-to-r from-red-500 to-red-600';
        $btnClasses = 'text-red-400 focus:ring-red-400 hover:bg-red-400';
    } elseif ($type === 'info') {
        $bgClasses = 'bg-gradient-to-r from-blue-500 to-blue-600';
        $btnClasses = 'text-blue-400 focus:ring-blue-400 hover:bg-blue-400';
    }
@endphp

<div id="alert-component" class="alert fixed top-4 right-4 z-50 flex items-center p-4 text-white rounded-lg shadow-md w-96 {{ $bgClasses }}" role="alert">
    <!-- Icon -->
    <svg class="flex-shrink-0 w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 1 1 1 1v4h1a1 1 0 0 1 0 2Z" />
    </svg>
    <!-- Message -->
    <div class="ml-3 text-sm font-medium">
        {!! $message !!}
    </div>
    <!-- Close Button -->
    <button type="button" onclick="document.getElementById('alert-component').style.display='none'" class="ml-auto bg-transparent rounded-lg focus:ring-2 p-1.5 inline-flex items-center justify-center h-8 w-8 {{ $btnClasses }}">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l6 6m0 0l6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
    </button>
</div>

<script>
    // Automatically hide the alert after 15 seconds
    setTimeout(function() {
        var alertEl = document.getElementById('alert-component');
        if (alertEl) {
            alertEl.style.display = 'none';
        }
    }, 15000);
</script>
