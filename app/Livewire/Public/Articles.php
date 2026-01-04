<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Article;
use Livewire\Attributes\Layout;

class Articles extends Component
{
    use WithPagination;

    public $search = '';

    #[Layout('layouts.landing')]
    public function render()
    {
        $articles = Article::where('is_published', true)
            ->where(function($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('content', 'like', '%' . $this->search . '%');
            })
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.public.articles', [
            'articles' => $articles
        ]);
    }
}
