<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Dashboard extends Component
{
    #[Layout('layouts.admin')] 
    public function render()
    {
        // 1. Incident Types Distribution
        $incident_types = \App\Models\Incident::selectRaw('type, count(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        // 2. Monthly Trend (Last 6 Months)
        $monthly_trend = \App\Models\Incident::selectRaw('MONTH(created_at) as month, count(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');
            
        return view('livewire.admin.dashboard', [
            'users_count' => User::count(),
            'latest_users' => User::latest()->take(5)->get(),
            'incident_types' => $incident_types,
            'monthly_trend' => $monthly_trend,
        ]);
    }
}
