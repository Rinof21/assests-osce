<?php

namespace App\Livewire\Audit;

use App\Models\LaptopUnit;
use App\Models\LoanItem;
use Livewire\Component;

class Incomplete extends Component
{
    public function render()
    {
        // Simple authorization check
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            abort(403, 'Unauthorized.');
        }

        // Get all units with status 'Incomplete'
        $incompleteUnits = LaptopUnit::where('status', 'Incomplete')
            ->with('laptopType')
            ->get();

        // For each unit, let's find the last loan item where it was marked incomplete during check-in
        $details = [];
        foreach ($incompleteUnits as $unit) {
            $lastLoanItem = LoanItem::with(['loan.borrower'])
                ->where('laptop_unit_id', $unit->id)
                ->where(function($q) {
                    $q->where('has_charger_checkin', false)
                      ->orWhere('has_bag_checkin', false);
                })
                ->orderBy('id', 'desc')
                ->first();

            $details[$unit->id] = [
                'unit' => $unit,
                'loan_item' => $lastLoanItem,
            ];
        }

        return view('livewire.audit.incomplete', [
            'details' => $details
        ])->layout('layouts.app');
    }

    public function resolve($unitId)
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            session()->flash('error', 'Hanya Staff IT / Super Admin yang dapat merestorasi status kelengkapan laptop.');
            return;
        }

        $unit = LaptopUnit::findOrFail($unitId);
        $unit->update([
            'status' => 'Standby',
            'has_charger' => true,
            'condition_notes' => 'Kelengkapan telah lengkap/diganti baru pada ' . date('d M Y')
        ]);

        session()->flash('message', "Status unit {$unit->asset_tag} berhasil diresettle menjadi Standby.");
    }
}
