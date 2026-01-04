<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    public $confirmingUserDeletion = false;
    public $userToDeleteId = null;

    public function confirmDelete($userId)
    {
        $this->userToDeleteId = $userId;
        $this->confirmingUserDeletion = true;
        // The modal uses x-data check or wire:model/event. 
        // With blade component using 'name', we usually dispatch simple 'open-modal'.
        // But since we track state in Livewire for the action, we can simpler use wire:model if the modal supports it,
        // OR just rely on the boolean variable and an @if or wire:loading handled via dispatch.
        // Breeze modal uses x-on:open-modal.window
        
        $this->dispatch('open-modal', 'confirm-user-deletion');
    }

    public function deleteUser()
    {
        if (!$this->userToDeleteId) return;

        $user = User::find($this->userToDeleteId);
        
        // Prevent deleting self
        if ($user && $user->id !== auth()->id()) {
            $user->delete();
            $this->dispatch('user-deleted', name: $user->name);
        }

        $this->confirmingUserDeletion = false;
        $this->userToDeleteId = null;
        $this->dispatch('close-modal', 'confirm-user-deletion');
    }

    public function toggleBan(User $user)
    {
        if ($user->id === auth()->id()) {
            return;
        }

        $user->update(['is_banned' => !$user->is_banned]);
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return;
        }

        $user->update(['is_admin' => !$user->is_admin]);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.users.index', [
            'users' => User::where('name', 'like', '%'.$this->search.'%')
                ->orWhere('email', 'like', '%'.$this->search.'%')
                ->latest()
                ->paginate(10),
        ]);
    }
}
