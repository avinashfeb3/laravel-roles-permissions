<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Articles / Edit Article') }}
            </h2>
            <a href="{{ route('articles.index') }}" class="bg-slate-700 text-sm rounded-md px-3 py-2 text-white">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('articles.update', $article->id) }}" method="POST">
                        @csrf
                        <div>
                            <label for="title" class="text-lg font-medium">Article Title</label>
                            <div class="my-2">
                                <input value="{{ old('title', $article->title) }}" type="text" name="title"
                                    class="border-gray-300 shadow-sm w-1/2 rounded-lg"
                                    placeholder="Enter Article Title">
                                @error('title')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="text" class="text-lg font-medium">Content</label>
                                <div class="my-2">
                                    <textarea name="text" class="border-gray-300 shadow-sm w-1/2 rounded-lg" placeholder="Enter Article Text"
                                        rows="5">{{ old('text', $article->text) }}</textarea>
                                </div>
                                <div>
                                    <label for="author" class="text-lg font-medium">Author</label>
                                    <div class="my-2">
                                        <input value="{{ old('author', $article->author) }}" type="text" name="author"
                                            class="border-gray-300 shadow-sm w-1/2 rounded-lg"
                                            placeholder="Enter Article Author">
                                        @error('author')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button
                                        class="bg-slate-700 text-sm rounded-md px-5 py-3 my-2 text-white">Update</button>
                                </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
