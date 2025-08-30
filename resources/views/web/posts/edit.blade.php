@extends('layouts.web.app')

@section('title', 'Edit Post: ' . $post->title)
@section('meta_description', 'Edit and update your blog post')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Post</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Update and modify your blog post</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('posts.my-posts') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to My Posts
                </a>
                @if($post->status === 'published')
                    <a href="{{ route('blog.show', $post) }}" 
                       target="_blank"
                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-gray-800 to-black hover:from-gray-700 hover:to-gray-900 text-white font-medium rounded-lg transition-all duration-200">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        View Live
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data" id="post-form">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-edit text-gray-600 dark:text-gray-400 mr-2"></i>
                        Basic Information
                    </h3>
                    
                    <!-- Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-heading text-gray-500 mr-1"></i>
                            Post Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $post->title) }}"
                               class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('title') border-red-500 @enderror"
                               placeholder="Enter your post title..."
                               required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="mb-6">
                        <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-link text-gray-500 mr-1"></i>
                            URL Slug
                            <span class="text-xs text-gray-500 dark:text-gray-400">(auto-generated from title)</span>
                        </label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 text-sm text-gray-500 bg-gray-50 border border-r-0 border-gray-300 rounded-l-lg dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                {{ url('/blog/') }}/
                            </span>
                            <input type="text" 
                                   id="slug" 
                                   name="slug" 
                                   value="{{ old('slug', $post->slug) }}"
                                   class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-r-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('slug') border-red-500 @enderror"
                                   placeholder="your-post-slug">
                        </div>
                        @error('slug')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Excerpt -->
                    <div class="mb-6">
                        <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-align-left text-gray-500 mr-1"></i>
                            Excerpt
                            <span class="text-xs text-gray-500 dark:text-gray-400">(short description for previews)</span>
                        </label>
                        <textarea id="excerpt" 
                                  name="excerpt" 
                                  rows="3"
                                  maxlength="500"
                                  class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('excerpt') border-red-500 @enderror"
                                  placeholder="Write a brief summary of your post...">{{ old('excerpt', $post->excerpt) }}</textarea>
                        <div class="flex justify-between mt-1">
                            <div>
                                @error('excerpt')
                                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <span id="excerpt-count">{{ strlen(old('excerpt', $post->excerpt ?? '')) }}</span>/500 characters
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-file-alt text-gray-500 mr-1"></i>
                            Content <span class="text-red-500">*</span>
                        </label>
                        <textarea id="content" 
                                  name="content" 
                                  rows="15"
                                  class="tinymce-editor block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('content') border-red-500 @enderror"
                                  placeholder="Write your amazing content here..."
                                  required>{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Update Options -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-cog text-gray-600 dark:text-gray-400 mr-2"></i>
                        Update Options
                    </h3>
                    
                    <!-- Status -->
                    <div class="mb-6">
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-flag text-gray-500 mr-1"></i>
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" 
                                name="status" 
                                class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('status') border-red-500 @enderror"
                                required>
                            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>
                                <i class="fas fa-pencil-alt"></i> 📝 Draft
                            </option>
                            <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>
                                <i class="fas fa-rocket"></i> 🚀 Published
                            </option>
                            <option value="archived" {{ old('status', $post->status) === 'archived' ? 'selected' : '' }}>
                                <i class="fas fa-archive"></i> 📦 Archived
                            </option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Published Date -->
                    <div class="mb-6" id="publish-date-section" style="display: {{ old('status', $post->status) === 'published' ? 'block' : 'none' }};">
                        <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-calendar-alt text-gray-500 mr-1"></i>
                            Publish Date
                        </label>
                        <input type="datetime-local" 
                               id="published_at" 
                               name="published_at" 
                               value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                               class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('published_at') border-red-500 @enderror">
                        @error('published_at')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col space-y-3">
                        <button type="button" 
                                id="save-draft-btn"
                                class="w-full px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-500 hover:to-gray-600 text-white font-medium rounded-lg transition-all duration-200 flex items-center justify-center shadow-md">
                            <i class="fas fa-save mr-2"></i>
                            Save as Draft
                        </button>
                        
                        <button type="button" 
                                id="preview-btn"
                                class="w-full px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-400 hover:to-gray-500 text-white font-medium rounded-lg transition-all duration-200 flex items-center justify-center shadow-md">
                            <i class="fas fa-eye mr-2"></i>
                            Preview Changes
                        </button>
                        
                        <button type="submit" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-black to-gray-800 hover:from-gray-800 hover:to-gray-900 text-white font-bold rounded-lg transition-all duration-200 flex items-center justify-center shadow-lg">
                            <i class="fas fa-check-circle mr-2"></i>
                            Update Post
                        </button>
                    </div>

                    <!-- Post Info -->
                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="text-sm text-gray-600 dark:text-gray-400 space-y-2">
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-gray-500 mr-2 w-4"></i>
                                <span>Created: {{ $post->created_at->format('M j, Y \a\t g:i A') }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-500 mr-2 w-4"></i>
                                <span>Updated: {{ $post->updated_at->format('M j, Y \a\t g:i A') }}</span>
                            </div>
                            @if($post->views_count)
                                <div class="flex items-center">
                                    <i class="fas fa-eye text-gray-500 mr-2 w-4"></i>
                                    <span>Views: {{ number_format($post->views_count) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-image text-gray-600 dark:text-gray-400 mr-2"></i>
                        Featured Image
                    </h3>
                    
                    <!-- Current Image Display -->
                    @if($post->featured_image)
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Current Image:</label>
                            <div class="relative">
                                <img id="current-image" 
                                     src="{{ Storage::url($post->featured_image) }}" 
                                     alt="Current featured image" 
                                     class="w-full h-48 object-cover rounded-lg border border-gray-300 dark:border-gray-600">
                                <div class="absolute top-2 right-2">
                                    <label class="flex items-center bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                        <input type="checkbox" name="remove_image" value="1" class="mr-1">
                                        <i class="fas fa-trash mr-1"></i>
                                        Remove
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="mb-4">
                        <label for="featured_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ $post->featured_image ? 'Replace Image:' : 'Upload Image:' }}
                        </label>
                        <input type="file" 
                               id="featured_image" 
                               name="featured_image" 
                               accept="image/*"
                               class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 dark:file:bg-gray-700 dark:file:text-gray-300 @error('featured_image') border-red-500 @enderror">
                        @error('featured_image')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Image Preview -->
                    <div id="new-image-preview" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">New Image Preview:</label>
                        <img id="preview-img" src="" alt="New image preview" class="w-full h-48 object-cover rounded-lg border border-gray-300 dark:border-gray-600">
                        <button type="button" 
                                id="remove-new-image"
                                class="mt-2 text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200 flex items-center">
                            <i class="fas fa-times mr-1"></i>
                            Remove new image
                        </button>
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-folder text-gray-600 dark:text-gray-400 mr-2"></i>
                        Category
                    </h3>
                    
                    <select id="category_id" 
                            name="category_id" 
                            class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('category_id') border-red-500 @enderror"
                            required>
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tags -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-tags text-gray-600 dark:text-gray-400 mr-2"></i>
                        Tags
                    </h3>
                    
                    <div class="space-y-2 max-h-40 overflow-y-auto">
                        @foreach($tags as $tag)
                            <label class="flex items-center hover:bg-gray-50 dark:hover:bg-gray-700 p-2 rounded">
                                <input type="checkbox" 
                                       name="tags[]" 
                                       value="{{ $tag->id }}"
                                       {{ in_array($tag->id, old('tags', $selectedTags)) ? 'checked' : '' }}
                                       class="rounded border-gray-300 dark:border-gray-600 text-gray-600 shadow-sm focus:border-gray-300 focus:ring focus:ring-gray-200 focus:ring-opacity-50 dark:bg-gray-700 dark:focus:ring-gray-600">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $tag->name }}</span>
                                @if($tag->color)
                                    <span class="ml-1 w-3 h-3 rounded-full" style="background-color: {{ $tag->color }}"></span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                    @error('tags')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- SEO Section (Collapsible) -->
        <div class="mt-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                <button type="button" 
                        id="seo-toggle"
                        class="w-full px-6 py-4 text-left focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-inset rounded-t-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                            <i class="fas fa-search text-gray-600 dark:text-gray-400 mr-2"></i>
                            SEO Settings
                        </h3>
                        <i id="seo-arrow" class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200"></i>
                    </div>
                </button>
                
                <div id="seo-content" class="hidden px-6 pb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Meta Title -->
                        <div>
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-heading text-gray-500 mr-1"></i>
                                Meta Title
                            </label>
                            <input type="text" 
                                   id="meta_title" 
                                   name="meta_title" 
                                   value="{{ old('meta_title', $post->meta_title) }}"
                                   maxlength="60"
                                   class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('meta_title') border-red-500 @enderror"
                                   placeholder="SEO optimized title">
                            <div class="flex justify-between mt-1">
                                <div>
                                    @error('meta_title')
                                        <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    <span id="meta-title-count">{{ strlen(old('meta_title', $post->meta_title ?? '')) }}</span>/60 characters
                                </div>
                            </div>
                        </div>

                        <!-- Meta Description -->
                        <div>
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-align-left text-gray-500 mr-1"></i>
                                Meta Description
                            </label>
                            <textarea id="meta_description" 
                                      name="meta_description" 
                                      rows="3"
                                      maxlength="160"
                                      class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('meta_description') border-red-500 @enderror"
                                      placeholder="Brief description for search engines">{{ old('meta_description', $post->meta_description) }}</textarea>
                            <div class="flex justify-between mt-1">
                                <div>
                                    @error('meta_description')
                                        <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    <span id="meta-description-count">{{ strlen(old('meta_description', $post->meta_description ?? '')) }}</span>/160 characters
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Danger Zone -->
    <div class="mt-8">
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-red-800 dark:text-red-200 mb-4 flex items-center">
                <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                Danger Zone
            </h3>
            <p class="text-sm text-red-700 dark:text-red-300 mb-4">
                Once you delete this post, there is no going back. This action cannot be undone and will permanently remove the post and all its associated data.
            </p>
            <form method="POST" action="{{ route('posts.destroy', $post) }}" class="inline-block"
                  onsubmit="return confirm('Are you absolutely sure you want to delete this post?\n\nPost: {{ $post->title }}\n\nThis action cannot be undone!')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-medium rounded-lg transition-all duration-200">
                    <i class="fas fa-trash mr-2"></i>
                    Delete Post Permanently
                </button>
            </form>
        </div>
    </div>

    <!-- Navigation -->
    <div class="mt-8 flex justify-center">
        <a href="{{ route('posts.my-posts') }}" 
           class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to My Posts
        </a>
    </div>
</div>

<!-- TinyMCE and Custom JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize TinyMCE
    tinymce.init({
        selector: '.tinymce-editor',
        height: 400,
        plugins: 'advlist autolink lists link image charmap preview anchor pagebreak insertdatetime media table code help wordcount autosave',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | link image media table | code preview | help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }',
        menubar: false,
        branding: false,
        promotion: false,
        relative_urls: false,
        remove_script_host: false,
        convert_urls: true,
        image_uploadtab: true,
        file_picker_types: 'image',
        automatic_uploads: false,
        images_upload_url: '{{ route("posts.upload-image") }}',
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr, formData;
            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', '{{ route("posts.upload-image") }}');
            xhr.setRequestHeader("X-CSRF-TOKEN", document.querySelector('meta[name="csrf-token"]').content);
            
            xhr.onload = function() {
                var json;
                if (xhr.status != 200) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }
                json = JSON.parse(xhr.responseText);
                if (!json || typeof json.url != 'string') {
                    failure('Invalid JSON: ' + xhr.responseText);
                    return;
                }
                success(json.url);
            };
            
            formData = new FormData();
            formData.append('image', blobInfo.blob(), blobInfo.filename());
            xhr.send(formData);
        },
        setup: function (editor) {
            editor.on('change', function () {
                editor.save();
            });
        }
    });

    // Auto-generate slug from title (but respect manual changes)
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    
    titleInput.addEventListener('input', function() {
        const title = this.value;
        const slug = title
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        
        if (!slugInput.dataset.manual) {
            slugInput.value = slug;
        }
    });

    // Mark slug as manually edited
    slugInput.addEventListener('input', function() {
        this.dataset.manual = 'true';
    });

    // Status change handler
    const statusSelect = document.getElementById('status');
    const publishDateSection = document.getElementById('publish-date-section');
    
    statusSelect.addEventListener('change', function() {
        if (this.value === 'published') {
            publishDateSection.style.display = 'block';
        } else {
            publishDateSection.style.display = 'none';
        }
    });

    // Character counters
    function setupCharacterCounter(inputId, counterId, maxLength) {
        const input = document.getElementById(inputId);
        const counter = document.getElementById(counterId);
        
        if (input && counter) {
            input.addEventListener('input', function() {
                const length = this.value.length;
                counter.textContent = length;
                
                if (length > maxLength * 0.9) {
                    counter.classList.add('text-yellow-600');
                    counter.classList.remove('text-gray-500');
                } else {
                    counter.classList.remove('text-yellow-600');
                    counter.classList.add('text-gray-500');
                }
                
                if (length > maxLength) {
                    counter.classList.add('text-red-600');
                    counter.classList.remove('text-yellow-600');
                } else {
                    counter.classList.remove('text-red-600');
                }
            });
        }
    }

    setupCharacterCounter('excerpt', 'excerpt-count', 500);
    setupCharacterCounter('meta_title', 'meta-title-count', 60);
    setupCharacterCounter('meta_description', 'meta-description-count', 160);

    // Image preview for new uploads
    const imageInput = document.getElementById('featured_image');
    const newImagePreview = document.getElementById('new-image-preview');
    const previewImg = document.getElementById('preview-img');
    const removeNewImageBtn = document.getElementById('remove-new-image');
    const currentImage = document.getElementById('current-image');

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                newImagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            newImagePreview.classList.add('hidden');
        }
    });

    removeNewImageBtn.addEventListener('click', function() {
        imageInput.value = '';
        newImagePreview.classList.add('hidden');
        previewImg.src = '';
    });

    // Handle remove current image checkbox
    const removeImageCheckbox = document.querySelector('input[name="remove_image"]');
    if (removeImageCheckbox && currentImage) {
        removeImageCheckbox.addEventListener('change', function() {
            if (this.checked) {
                currentImage.style.opacity = '0.5';
                currentImage.style.filter = 'grayscale(100%)';
            } else {
                currentImage.style.opacity = '1';
                currentImage.style.filter = 'none';
            }
        });
    }

    // SEO section toggle
    const seoToggle = document.getElementById('seo-toggle');
    const seoContent = document.getElementById('seo-content');
    const seoArrow = document.getElementById('seo-arrow');

    seoToggle.addEventListener('click', function() {
        if (seoContent.classList.contains('hidden')) {
            seoContent.classList.remove('hidden');
            seoArrow.classList.add('fa-chevron-up');
            seoArrow.classList.remove('fa-chevron-down');
        } else {
            seoContent.classList.add('hidden');
            seoArrow.classList.remove('fa-chevron-up');
            seoArrow.classList.add('fa-chevron-down');
        }
    });

    // Button handlers
    const form = document.getElementById('post-form');
    const saveDraftBtn = document.getElementById('save-draft-btn');
    const previewBtn = document.getElementById('preview-btn');

    saveDraftBtn.addEventListener('click', function() {
        document.getElementById('status').value = 'draft';
        form.submit();
    });

    previewBtn.addEventListener('click', function() {
        // Open current post in new window for preview
        @if($post->status === 'published')
            window.open('{{ route('blog.show', $post) }}', '_blank');
        @else
            alert('Preview is only available for published posts. Please publish the post first to preview it.');
        @endif
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const content = tinymce.get('content').getContent().trim();
        const category = document.getElementById('category_id').value;

        if (!title) {
            alert('Please enter a post title.');
            e.preventDefault();
            return;
        }

        if (!content) {
            alert('Please enter post content.');
            e.preventDefault();
            return;
        }

        if (!category) {
            alert('Please select a category.');
            e.preventDefault();
            return;
        }

        // Show loading state on submit button
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
        submitBtn.disabled = true;
    });

    // Auto-save functionality (optional)
    let autoSaveTimer;
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(function() {
            console.log('Auto-saving changes...');
            // Implement auto-save functionality here if needed
        }, 30000); // Auto-save every 30 seconds
    }

    // Trigger auto-save on content change
    titleInput.addEventListener('input', autoSave);
    document.getElementById('excerpt').addEventListener('input', autoSave);
});
</script>

<style>
/* Custom styles for better UX */
.tinymce-editor {
    min-height: 400px;
}

/* Loading spinner for TinyMCE */
.mce-tinymce {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    border-radius: 0.5rem;
}

/* Custom checkbox styles */
input[type="checkbox"]:checked {
    background-color: #4b5563;
    border-color: #4b5563;
}

/* File input styles */
input[type="file"]::-webkit-file-upload-button {
    appearance: none;
    background: linear-gradient(to right, #6b7280, #4b5563);
    border: none;
    border-radius: 0.5rem;
    color: white;
    cursor: pointer;
    font-size: 0.875rem;
    font-weight: 500;
    margin-right: 1rem;
    padding: 0.5rem 1rem;
    transition: background-color 0.2s;
}

input[type="file"]::-webkit-file-upload-button:hover {
    background: linear-gradient(to right, #4b5563, #374151);
}

/* Dark mode adjustments */
@media (prefers-color-scheme: dark) {
    .mce-tinymce {
        border-color: #374151 !important;
    }
}

/* Character counter color transitions */
.text-yellow-600, .text-red-600 {
    transition: color 0.2s ease-in-out;
}

/* Button hover effects */
button, .btn {
    transition: all 0.2s ease-in-out;
}

button:hover:not(:disabled) {
    transform: translateY(-1px);
}

button:active {
    transform: translateY(0);
}

/* Form section animations */
.bg-white, .bg-gray-800 {
    transition: box-shadow 0.3s ease-in-out;
}

.bg-white:hover, .bg-gray-800:hover {
    box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Image preview styles */
#current-image, #preview-img {
    transition: all 0.3s ease-in-out;
}

/* SEO toggle animation */
#seo-arrow {
    transition: transform 0.2s ease-in-out;
}

#seo-content {
    transition: all 0.3s ease-in-out;
}

/* Tag checkbox container */
.max-h-40 {
    scrollbar-width: thin;
    scrollbar-color: #d1d5db #f9fafb;
}

.max-h-40::-webkit-scrollbar {
    width: 4px;
}

.max-h-40::-webkit-scrollbar-track {
    background: #f9fafb;
    border-radius: 2px;
}

.max-h-40::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 2px;
}

.max-h-40::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}

/* Dark mode scrollbar */
@media (prefers-color-scheme: dark) {
    .max-h-40 {
        scrollbar-color: #6b7280 #374151;
    }
    
    .max-h-40::-webkit-scrollbar-track {
        background: #374151;
    }
    
    .max-h-40::-webkit-scrollbar-thumb {
        background: #6b7280;
    }
    
    .max-h-40::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }
}

/* Gradient button animations */
.bg-gradient-to-r {
    background-size: 200% 200%;
    animation: gradient-shift 3s ease infinite;
}

@keyframes gradient-shift {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

/* Disabled state for buttons */
button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}
</style>
@endsection