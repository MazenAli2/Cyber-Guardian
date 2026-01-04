<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

class LandingPage extends Component
{
    public function mount()
    {
        // Rule 16: Admin cannot visit the main site page
        if (auth()->check() && auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        // Redirect logged-in regular users to their dashboard as well?
        // Usually landing page is for guests. But users might want to see it.
        // Prompt says "Admin interface is limited only to management". 
        // It doesn't explicitly forbid regular users from seeing home.
    }

    #[Layout('layouts.landing')] 
    public function render()
    {
        return view('livewire.landing-page', [
            'articles' => \App\Models\Article::where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get()
        ]);
    }
}
