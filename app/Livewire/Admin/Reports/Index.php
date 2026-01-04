<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Incident;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    public $confirmingReportDeletion = false;
    public $reportToDeleteId = null;

    public function confirmDelete($reportId)
    {
        $this->reportToDeleteId = $reportId;
        $this->confirmingReportDeletion = true;
        $this->dispatch('open-modal', 'confirm-report-deletion');
    }

    public function deleteReport()
    {
        if (!$this->reportToDeleteId) return;

        $report = Incident::find($this->reportToDeleteId);
        if ($report) {
            $report->delete();
            $this->dispatch('report-deleted'); 
        }

        $this->confirmingReportDeletion = false;
        $this->reportToDeleteId = null;
        $this->dispatch('close-modal', 'confirm-report-deletion');
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.reports.index', [
            'reports' => Incident::with('user')
                ->where('subject', 'like', '%'.$this->search.'%')
                ->orWhereHas('user', function ($query) {
                    $query->where('name', 'like', '%'.$this->search.'%');
                })
                ->latest()
                ->paginate(10),
        ]);
    }
}
