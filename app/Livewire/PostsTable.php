<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class PostsTable extends Component
{
    public $posts = [];

    protected $listeners = ['postUpdated' => 'loadPosts'];

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::latest()->get();
    }

    public function render()
    {
        return view('livewire.posts-table');
    }
}
