<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Edit extends Component
{
    use WithFileUploads;

    public Article $article;

    #[Validate('required|string|max:255')]
    public $title = '';

    #[Validate('required|string')]
    public $content = '';

    #[Validate('nullable|image|max:2048')]
    public $image;

    #[Validate('required|string|in:general,news,security,fraud')]
    public $category = 'general';

    public $is_published = true;

    public function mount(Article $article)
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->content = $article->content;
        $this->category = $article->category;
        $this->is_published = $article->is_published;
    }

    public function save()
    {
        $this->validate();

        $slug = Str::slug($this->title);
        // Ensure slug uniqueness if changed
        if ($slug !== $this->article->slug) {
            $count = Article::where('slug', 'like', "{$slug}%")->where('id', '!=', $this->article->id)->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
        }

        $imagePath = $this->article->image_path;
        if ($this->image) {
            if ($this->article->image_path) {
                Storage::disk('public')->delete($this->article->image_path);
            }
            $imagePath = $this->image->store('articles', 'public');
        }

        $this->article->update([
            'title' => $this->title,
            'slug' => $slug,
            'content' => $this->content,
            'image_path' => $imagePath,
            'category' => $this->category,
            'is_published' => $this->is_published,
        ]);

        session()->flash('status', 'article-updated');

        $this->redirect(route('admin.articles.index'), navigate: true);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.articles.edit');
    }
}
