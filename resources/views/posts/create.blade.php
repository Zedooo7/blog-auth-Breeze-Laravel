<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Create Post
        </h2>
    </x-slot>

    @if (session('success'))
        @push('scripts')
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Done!',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false
                });
            </script>
        @endpush
    @endif

    <form method="POST" action="{{ route('posts.store') }}" class="max-w-2xl mx-auto mt-6 bg-white p-6 rounded shadow">
        @csrf

        <div class="mb-4">
            <label class="block font-medium text-sm text-gray-700" for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Title">
        </div>

        <div class="mb-4">
            <label class="block font-medium text-sm text-gray-700" for="description">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Leave a description here">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium text-sm text-gray-700" for="post_creator">Post Creator</label>
            <select id="post_creator" name="post_creator"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-6">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Submit Post
            </button>
        </div>
    </form>
</x-app-layout>
