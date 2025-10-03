<tr>
    <td class="border px-4 py-2">{{ $post->id }}</td>
    <td class="border px-4 py-2">{{ $post->title }}</td>
    <td class="border px-4 py-2">{{ $post->content }}</td>
    <td class="border px-4 py-2">
        {{ $post->is_archived ? 'Yes' : 'No' }}
    </td>
    <td class="border px-4 py-2">
        @if(!$post->is_archived)
            <button
                wire:click="archive"
                class="bg-red-500 text-white px-3 py-1 rounded">
                Archive
            </button>
        @endif
    </td>
</tr>
