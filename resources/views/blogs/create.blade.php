@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold text-center mb-6">Yeni Blog Əlavə Et</h1>

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation max-w-2xl mx-auto" novalidate>
        @csrf
        <div class="mb-5">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Başlıq:</label>
            <input type="text" 
                   class="w-full p-3 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror" 
                   id="title" 
                   name="title" 
                   value="{{ old('title') }}" 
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
                name="content" 
                rows="8" 
                required>{{ old('content') }}</textarea>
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
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                Əlavə Et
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