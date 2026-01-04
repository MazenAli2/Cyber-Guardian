<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Str;

class Create extends Component
{
    use WithFileUploads;

    #[Validate('required|string|max:255')]
    public $title = '';

    #[Validate('required|string')]
    public $content = '';

    #[Validate('nullable|image|max:2048')] // 2MB Max
    public $image;

    #[Validate('required|string|in:general,news,security,fraud')]
    public $category = 'general';

    public $is_published = true;

    public function save()
    {
        $this->validate();

        $slug = Str::slug($this->title);
        $count = Article::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('articles', 'public');
        }

        Article::create([
            'title' => $this->title,
            'slug' => $slug,
            'content' => $this->content,
            'image_path' => $imagePath,
            'category' => $this->category,
            'is_published' => $this->is_published,
            'published_at' => $this->is_published ? now() : null,
        ]);

        session()->flash('status', 'article-created');

        $this->redirect(route('admin.articles.index'), navigate: true);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.articles.create');
    }
}
