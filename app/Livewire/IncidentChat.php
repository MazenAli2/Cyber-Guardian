<?php

namespace App\Livewire;

use App\Models\Incident;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

use Livewire\WithFileUploads;

class IncidentChat extends Component
{
    use WithFileUploads;

    public Incident $incident;
    public $body = '';
    public $attachment;

    public function mount(Incident $incident)
    {
        $this->incident = $incident;
    }

    public function sendMessage()
    {
        $this->validate([
            'body' => ['nullable', 'string', 'max:1000', 'required_without:attachment'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,doc,docx'], // Max 10MB
        ]);

        $attachmentPath = null;
        if ($this->attachment) {
            $attachmentPath = $this->attachment->store('chat-attachments', 'public');
        }

        Message::create([
            'incident_id' => $this->incident->id,
            'user_id' => Auth::id(),
            'body' => $this->body ?? '',
            'attachment_path' => $attachmentPath,
            'is_admin_reply' => Auth::user()->is_admin,
        ]);

        $this->reset(['body', 'attachment']);
    }

    public function render()
    {
        return view('livewire.incident-chat', [
            'messages' => $this->incident->messages()
                ->with('user')
                ->oldest()
                ->get()
        ]);
    }
}
