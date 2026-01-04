<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    public $confirmingArticleDeletion = false;
    public $articleToDeleteId = null;

    public function confirmDelete($articleId)
    {
        $this->articleToDeleteId = $articleId;
        $this->confirmingArticleDeletion = true;
        $this->dispatch('open-modal', 'confirm-article-deletion');
    }

    public function deleteArticle()
    {
        if (!$this->articleToDeleteId) return;
        
        $article = Article::find($this->articleToDeleteId);

        if ($article) {
            if ($article->image_path) {
                Storage::disk('public')->delete($article->image_path);
            }
            $article->delete();
            $this->dispatch('article-deleted'); 
        }

        $this->confirmingArticleDeletion = false;
        $this->articleToDeleteId = null;
        $this->dispatch('close-modal', 'confirm-article-deletion');
    }

    public function togglePublished(Article $article)
    {
        $article->update([
            'is_published' => !$article->is_published
        ]);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.articles.index', [
            'articles' => Article::where('title', 'like', '%'.$this->search.'%')
                ->latest()
                ->paginate(10),
        ]);
    }
}
