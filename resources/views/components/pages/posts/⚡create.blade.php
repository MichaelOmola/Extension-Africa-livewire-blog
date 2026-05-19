<?php

use function Livewire\Volt\{state};

use App\Models\Post;
use Illuminate\Support\Str;

state([
    'title' => '',
    'content' => ''
]);

$save = function () {

    $this->validate([
        'title' => 'required|min:5',
        'content' => 'required|min:10'
    ]);

    Post::create([
        'title' => $this->title,
        'slug' => Str::slug($this->title),
        'content' => $this->content
    ]);

    return redirect()->route('posts.index');
};
?>
<div class="max-w-2xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">
        Create Post
    </h1>

    <form wire:submit="save" class="space-y-4">

        <div>
            <label class="block mb-2">Title</label>
            <input 
                type="text"
                wire:model="title"
                class="w-full border rounded p-2"
            >
        </div>

        <div>
            <label class="block mb-2">Content</label>

            <textarea 
                wire:model="content"
                rows="6"
                class="w-full border rounded p-2"
            ></textarea>
        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            Publish Post
        </button>

    </form>

</div>