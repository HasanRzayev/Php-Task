```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-10 max-w-2xl">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Blogu Redaktə Et</h1>

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-5">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Başlıq:</label>
            <input type="text" 
                   class="w-full p-3 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror" 
                   id="title" 
                   name="title" 
                   value="{{ old('title', $blog->title) }}" 
                   required>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Məzmun:</label>
            <textarea 
                class="w-full p-3 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('content') border-red-500 @enderror" 
                id="content" 
                name="content" required
                rows="8">{{ old('content', $blog->content) }}</textarea>
            @error('content')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="main_image" class="block text-sm font-medium text-gray-700 mb-2">Əsas Şəkil:</label>
            <input type="file" 
                   class="w-full p-3 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('main_image') border-red-500 @enderror" 
                   id="main_image" 
                   name="main_image" 
                   accept="image/*">
            @error('main_image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            @if($blog->main_image)
                <div class="mt-4">
                    <p class="text-sm text-gray-600">Hazırkı şəkil:</p>
                    <img src="{{ asset('storage/' . $blog->main_image) }}" 
                         alt="Blog Şəkli" 
                         class="mt-2 rounded-md shadow-sm max-w-[150px]">
                </div>
            @endif
        </div>

        <div class="flex justify-end">
            <button type="submit" 
                    class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition-colors">
                Yenilə
            </button>
        </div>
    </form>
</div>

@section('scripts')
<script>
(function () {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
</script>
@endsection
```