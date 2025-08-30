@extends('layouts.admin.app')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ isset($tag) ? 'Edit Tag' : 'Create New Tag' }}
                </h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ isset($tag) ? 'Update tag information' : 'Create a new tag for your blog posts' }}
                </p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('admin.tags.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Tags
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ isset($tag) ? route('admin.tags.update', $tag) : route('admin.tags.store') }}" 
          method="POST" 
          class="space-y-6">
        @csrf
        @if(isset($tag))
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Basic Information</h3>
                    
                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tag Name *
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $tag->name ?? '') }}" 
                               required
                               class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Enter tag name">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="mb-4">
                        <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Slug
                        </label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 text-sm text-gray-500 bg-gray-50 dark:bg-gray-600 border border-r-0 border-gray-300 dark:border-gray-600 rounded-l-md">
                                {{ url('/tag') }}/
                            </span>
                            <input type="text" 
                                   name="slug" 
                                   id="slug" 
                                   value="{{ old('slug', $tag->slug ?? '') }}" 
                                   class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-r-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="auto-generated-from-name">
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave empty to auto-generate from name</p>
                        @error('slug')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Color -->
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tag Color *
                        </label>
                        <div class="flex items-center space-x-4">
                            <input type="color" 
                                   name="color" 
                                   id="color" 
                                   value="{{ old('color', $tag->color ?? '#3B82F6') }}" 
                                   required
                                   class="w-16 h-10 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700">
                            
                            <input type="text" 
                                   id="color-text" 
                                   value="{{ old('color', $tag->color ?? '#3B82F6') }}" 
                                   class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="#3B82F6">
                            
                            <div class="w-10 h-10 rounded-md border border-gray-300 dark:border-gray-600" 
                                 id="color-preview" 
                                 style="background-color: {{ old('color', $tag->color ?? '#3B82F6') }}"></div>
                        </div>
                        
                        <!-- Popular Colors -->
                        <div class="mt-3">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Popular colors:</p>
                            <div class="flex flex-wrap gap-2" id="popular-colors">
                                <!-- Colors will be loaded via JavaScript -->
                            </div>
                        </div>
                        
                        @error('color')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Preview -->
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Preview</h3>
                    <div class="flex items-center space-x-4">
                        <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border" 
                             id="tag-preview"
                             style="background-color: {{ old('color', $tag->color ?? '#3B82F6') }}20; border-color: {{ old('color', $tag->color ?? '#3B82F6') }}; color: {{ old('color', $tag->color ?? '#3B82F6') }}">
                            <span id="preview-name">{{ old('name', $tag->name ?? 'Sample Tag') }}</span>
                        </div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">This is how your tag will appear</span>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Tag Settings -->
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Settings</h3>
                    
                    <!-- Status -->
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1" 
                                   {{ old('is_active', $tag->is_active ?? true) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Active</span>
                        </label>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Inactive tags won't be visible on the website</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col space-y-2">
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                            {{ isset($tag) ? 'Update Tag' : 'Create Tag' }}
                        </button>
                        
                        @if(isset($tag))
                            <a href="{{ route('admin.tags.show', $tag) }}" 
                               class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                                View Tag
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Tag Statistics (Edit only) -->
                @if(isset($tag))
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Total Posts:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $tag->posts()->count() }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Published Posts:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $tag->activePosts()->count() }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Draft Posts:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $tag->posts()->where('status', 'draft')->count() }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Created:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $tag->created_at->format('M j, Y') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Last Updated:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $tag->updated_at->format('M j, Y') }}</span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Color Guide -->
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Color Guide</h3>
                    <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <p>• Choose colors that complement your brand</p>
                        <p>• Use consistent colors for related topics</p>
                        <p>• Ensure good contrast for readability</p>
                        <p>• Consider accessibility guidelines</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Popular colors data
const popularColors = [
    '#3B82F6', // Blue
    '#EF4444', // Red
    '#10B981', // Green
    '#F59E0B', // Yellow
    '#8B5CF6', // Purple
    '#EC4899', // Pink
    '#06B6D4', // Cyan
    '#84CC16', // Lime
    '#F97316', // Orange
    '#6366F1', // Indigo
    '#14B8A6', // Teal
    '#F43F5E', // Rose
];

// Initialize popular colors
document.addEventListener('DOMContentLoaded', function() {
    const popularColorsContainer = document.getElementById('popular-colors');
    
    popularColors.forEach(color => {
        const colorButton = document.createElement('button');
        colorButton.type = 'button';
        colorButton.className = 'w-6 h-6 rounded border border-gray-300 dark:border-gray-600 hover:scale-110 transition-transform';
        colorButton.style.backgroundColor = color;
        colorButton.title = color;
        colorButton.onclick = () => setColor(color);
        
        popularColorsContainer.appendChild(colorButton);
    });
});

// Set color function
function setColor(color) {
    document.getElementById('color').value = color;
    document.getElementById('color-text').value = color;
    updatePreview();
}

// Auto-generate slug from name
document.getElementById('name').addEventListener('input', function() {
    const name = this.value;
    const slugField = document.getElementById('slug');
    
    // Only auto-generate if slug field is empty
    if (!slugField.value) {
        const slug = name
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        
        slugField.value = slug;
    }
    
    // Update preview
    updatePreview();
});

// Color input synchronization
document.getElementById('color').addEventListener('input', function() {
    document.getElementById('color-text').value = this.value;
    updatePreview();
});

document.getElementById('color-text').addEventListener('input', function() {
    const color = this.value;
    if (/^#[0-9A-Fa-f]{6}$/.test(color)) {
        document.getElementById('color').value = color;
        updatePreview();
    }
});

// Update preview function
function updatePreview() {
    const name = document.getElementById('name').value || 'Sample Tag';
    const color = document.getElementById('color').value;
    
    const preview = document.getElementById('tag-preview');
    const previewName = document.getElementById('preview-name');
    const colorPreview = document.getElementById('color-preview');
    
    previewName.textContent = name;
    preview.style.backgroundColor = color + '20';
    preview.style.borderColor = color;
    preview.style.color = color;
    colorPreview.style.backgroundColor = color;
}

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const color = document.getElementById('color').value;
    
    if (!name) {
        e.preventDefault();
        alert('Please enter a name for the tag.');
        document.getElementById('name').focus();
        return;
    }
    
    if (!/^#[0-9A-Fa-f]{6}$/.test(color)) {
        e.preventDefault();
        alert('Please enter a valid color in hex format (e.g., #3B82F6).');
        document.getElementById('color-text').focus();
        return;
    }
});

// Initialize preview on page load
updatePreview();
</script>
@endsection