```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-10 max-w-3xl">
    <h1 class="text-4xl font-bold text-gray-800 mb-6">{{ $blog->title }}</h1>

    @if($blog->main_image)
        <img src="{{ asset('storage/' . $blog->main_image) }}" 
             alt="{{ $blog->title }}" 
             class="w-full max-w-md mx-auto rounded-lg shadow-md mb-8">
    @endif

    <div class="prose prose-lg text-gray-700 mb-8">
        {!! nl2br(e($blog->content)) !!}
    </div>

    <div class="flex justify-start">
        <a href="{{ route('blogs.index') }}" 
           class="inline-block bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
            Geri
        </a>
    </div>
</div>
@endsection
```