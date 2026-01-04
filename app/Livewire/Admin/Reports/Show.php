<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Incident;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Show extends Component
{
    public Incident $incident;
    public $status;
    public $admin_notes;

    public function mount(Incident $incident)
    {
        $this->incident = $incident;
        $this->status = $incident->status;
        $this->admin_notes = $incident->admin_notes;
    }

    public function updateStatus()
    {
        $oldStatus = $this->incident->status;
        
        $this->incident->update([
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,
        ]);

        // Notify user about status change
        if ($oldStatus !== $this->status) {
            $this->incident->user->notify(new \App\Notifications\IncidentStatusChanged($this->incident, $oldStatus, $this->status));
        }

        session()->flash('status', 'incident-updated');
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.reports.show');
    }
}
