<?php

namespace App\Livewire;

use App\Models\Incident;
use Livewire\Component;
use Livewire\Attributes\Layout;

class UserReportShow extends Component
{
    public Incident $incident;

    public function mount(Incident $incident)
    {
        // Enforce ownership
        if ($incident->user_id !== auth()->id()) {
            abort(403);
        }

        $this->incident = $incident;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.user-report-show');
    }
}
