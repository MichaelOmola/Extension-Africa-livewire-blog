<?php

use Livewire\Volt\Component;
use App\Models\Post;
use Illuminate\Support\Str;

new class extends Component {

    public $title = '';
    public $content = '';

    public function createPost()
    {
        $this->validate([
            'title' => 'required|min:5',
            'content' => 'required|min:10'
        ]);

        Post::create([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'content' => $this->content
        ]);

        session()->flash('message', 'Post created successfully!');

        $this->reset(['title','content']);
    }

};
?>

<div class="max-w-2xl mx-auto mt-10">

    <h1 class="text-2xl font-bold mb-6">Create Post</h1>

    @if (session()->has('message'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="createPost">

        <div class="mb-4">
            <label class="block font-semibold">Title</label>

            <input 
                type="text"
                wire:model="title"
                class="w-full border rounded p-2"
            >

            @error('title')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Content</label>

            <textarea
                wire:model="content"
                class="w-full border rounded p-2"
                rows="6"
            ></textarea>

            @error('content')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <button 
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            Publish Post
        </button>

    </form>

</div>