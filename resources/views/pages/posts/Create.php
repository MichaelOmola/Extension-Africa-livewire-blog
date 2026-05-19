<?php

namespace App\Livewire\Pages\Posts;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Str;

class Create extends Component
{
    public $title;
    public $content;

    public function save()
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

        return redirect()->route('posts.index');
    }

    public function render()
    {
        return view('livewire.pages.posts.create');
    }
}
