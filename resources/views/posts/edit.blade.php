<x-layout>
    <x-slot:title>
        Edit Post
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Edit Post</h2>
            </div>

            <div class="px-6 py-4">
                <form method="POST" action="{{ route('posts.update', $post['id']) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ $post['title'] }}"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-2 px-3 border"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-2 px-3 border"
                        >{{ $post['description'] }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label for="creator_name" class="block text-sm font-medium text-gray-700 mb-1">Creator Name</label>
                        <input
                            type="text"
                            id="creator_name"
                            name="creator_name"
                            value="{{ $post['creator']['name'] }}"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-2 px-3 border"
                        >
                    </div>

                    <div class="mb-6">
                        <label for="creator_email" class="block text-sm font-medium text-gray-700 mb-1">Creator Email</label>
                        <input
                            type="email"
                            id="creator_email"
                            name="creator_email"
                            value="{{ $post['creator']['email'] }}"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 py-2 px-3 border"
                        >
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('posts.index') }}" class="px-4 py-2 bg-gray-600 text-white font-medium rounded hover:bg-gray-700">
                            Cancel
                        </a>
                        <x-button type="submit" class="bg-green-600 hover:bg-green-700 focus:ring-green-500">
                            Update
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>