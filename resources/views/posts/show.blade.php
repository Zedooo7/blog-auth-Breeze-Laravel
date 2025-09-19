<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Show Post
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-2 text-gray-900 dark:text-gray-100">{{ $post->title }}</h1>
            <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">{{ $post->user->name }}</h3>
            <h4 class="text-sm text-gray-500 dark:text-gray-400">{{ $post->user->email }}</h4>
            <p class="mt-4 text-gray-800 dark:text-gray-200">{{ $post->description }}</p>

            <div class="mt-6">
                <a href="{{ route('posts.index') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
