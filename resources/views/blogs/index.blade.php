@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-5xl px-4 py-12 bg-white shadow-xl rounded-lg">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold text-gray-900">📚 Bloglar</h1>
            <a href="{{ route('blogs.create') }}" 
               class="mt-6 inline-block bg-gradient-to-r from-blue-500 to-blue-700 text-white px-6 py-3 rounded-full shadow-lg hover:from-blue-600 hover:to-blue-800 transform hover:-translate-y-0.5 transition-all duration-300 ease-in-out">
                + Yeni Blog Əlavə Et
            </a>
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full text-center border-collapse">
                <thead class="bg-gradient-to-r from-blue-500 to-blue-700 text-white">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold uppercase tracking-wider">ID</th>
                        <th class="px-6 py-4 text-sm font-semibold uppercase tracking-wider">Başlıq</th>
                        <th class="px-6 py-4 text-sm font-semibold uppercase tracking-wider">Əməliyyatlar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs as $blog)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-700 font-medium">{{ $blog->id }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('blogs.show', $blog->id) }}" class="text-blue-600 hover:underline">
                                {{ $blog->title }}
                            </a>
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('blogs.edit', $blog->id) }}" 
                               class="px-4 py-2 rounded-lg bg-green-500 text-white hover:bg-green-600 transition">
                                ✏️ Redaktə
                            </a>
                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition"
                                        onclick="return confirm('Silmək istədiyinizə əminsiniz?')">
                                    🗑️ Sil
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-center">
            {{ $blogs->links() }}
        </div>
    </div>
</div>
@endsection
