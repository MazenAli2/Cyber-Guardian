<?php

namespace App\Livewire;

use App\Models\Incident;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class UserReports extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.user-reports', [
            'reports' => Incident::where('user_id', auth()->id())
                ->latest()
                ->paginate(5)
        ]);
    }
}
