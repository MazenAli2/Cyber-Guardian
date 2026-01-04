<?php

namespace App\Livewire;

use App\Models\Incident;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

class ReportIncident extends Component
{
    #[Validate('required|string|max:255')]
    public $subject = '';

    #[Validate('required|string|in:financial,blackmail,phishing,other')]
    public $type = 'financial';

    #[Validate('required|string|min:10')]
    public $description = '';

    public function save()
    {
        $this->validate();

        $incident = Incident::create([
            'user_id' => auth()->id(),
            'subject' => $this->subject,
            'type' => $this->type,
            'description' => $this->description,
            'status' => 'pending',
        ]);

        // Notify all admins about new incident
        $admins = \App\Models\User::where('is_admin', true)->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewIncidentSubmitted($incident));

        session()->flash('status', 'report-submitted');

        $this->redirect(route('report.index'), navigate: true);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.report-incident');
    }
}
