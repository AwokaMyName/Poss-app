@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Edit Kategori</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Nama Kategori</label>
            <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" value="{{ old('name', $category->name) }}">
            @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Deskripsi</label>
            <textarea id="description" name="description" class="w-full px-3 py-2 border border-gray-300 rounded" rows="4">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Perbarui</button>
            <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
