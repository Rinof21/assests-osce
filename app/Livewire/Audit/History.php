<?php

namespace App\Livewire\Audit;

use App\Models\LaptopUnit;
use App\Models\LoanItem;
use Livewire\Component;

class History extends Component
{
    public $selectedUnitId;
    public $selectedUnit;
    public $historyItems = [];

    public function mount()
    {
        // Try to default to the first laptop unit if any exist
        $first = LaptopUnit::first();
        if ($first) {
            $this->selectedUnitId = $first->id;
            $this->loadHistory();
        }
    }

    public function updatedSelectedUnitId()
    {
        $this->loadHistory();
    }

    public function loadHistory()
    {
        if (empty($this->selectedUnitId)) {
            $this->selectedUnit = null;
            $this->historyItems = [];
            return;
        }

        $this->selectedUnit = LaptopUnit::with(['laptopModel', 'chargerType'])
            ->findOrFail($this->selectedUnitId);

        // Fetch all loan items related to this laptop unit, sorted newest first
        $this->historyItems = LoanItem::with(['loan'])
            ->where('laptop_unit_id', $this->selectedUnitId)
            ->orderBy('id', 'desc')
            ->get();
    }

    public function render()
    {
        // Simple authorization check
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            abort(403, 'Unauthorized.');
        }

        $units = LaptopUnit::orderBy('asset_tag', 'asc')->get();

        return view('livewire.audit.history', [
            'units' => $units,
        ])->layout('layouts.app');
    }
}
