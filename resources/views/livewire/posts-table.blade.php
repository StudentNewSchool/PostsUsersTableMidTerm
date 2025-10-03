<div class="p-4">
    <h2 class="text-xl font-bold mb-4">Posts</h2>
    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Title</th>
                <th class="px-4 py-2">Content</th>
                <th class="px-4 py-2">Archived</th>
                <th class="px-4 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                @livewire('posts-table-row', ['post' => $post], key($post->id))
            @endforeach
        </tbody>
    </table>
</div>
