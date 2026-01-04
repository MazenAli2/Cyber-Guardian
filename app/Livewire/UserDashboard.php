<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class UserDashboard extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        $user = auth()->user();
        
        return view('livewire.user-dashboard', [
            'stats' => [
                'total' => $user->incidents()->count(),
                'active' => $user->incidents()->whereIn('status', ['pending', 'investigating', 'new'])->count(),
                'resolved' => $user->incidents()->whereIn('status', ['resolved', 'closed'])->count(),
            ],
            'recent_reports' => $user->incidents()->latest()->take(5)->get(),
            'articles' => \App\Models\Article::where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get()
        ]);
    }
}
