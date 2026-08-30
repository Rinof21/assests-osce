<?php

namespace App\Livewire\Loan;

use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\LaptopUnit;
use Livewire\Component;

class LoanReturn extends Component
{
    public $loanId;
    public $loan;
    public $actual_return_date;

    // Check-in checklists for each item
    // Format: [ item_id => [ 'charger' => true, 'bag' => true, 'notes' => '' ] ]
    public $checkinItems = [];

    public function mount($loan = null)
    {
        $this->loanId = $loan;
        $this->actual_return_date = date('Y-m-d\TH:i');

        $this->loadLoanData();
    }

    public function loadLoanData()
    {
        $this->loan = Loan::with(['loanItems.laptopUnit.laptopType'])
            ->findOrFail($this->loanId);

        // Populate return checklists with default values (assuming all items are returned complete)
        foreach ($this->loan->loanItems as $item) {
            $this->checkinItems[$item->id] = [
                'charger' => $item->has_charger_checkout, // default to checkout value
                'bag' => $item->has_bag_checkout, // default to checkout value
                'notes' => ''
            ];
        }
    }

    public function render()
    {
        // Simple authorization check
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            abort(403, 'Unauthorized.');
        }

        return view('livewire.loan.loan-return')->layout('layouts.app');
    }

    public function submit()
    {
        $this->validate([
            'actual_return_date' => 'required|date',
            'checkinItems' => 'required|array',
        ]);

        $hasMissingAssets = false;

        // Iterate through each checkin item
        foreach ($this->checkinItems as $itemId => $checkin) {
            $item = LoanItem::findOrFail($itemId);
            
            // Update checklist columns
            $item->update([
                'has_charger_checkin' => $checkin['charger'],
                'has_bag_checkin' => $checkin['bag'],
                'checkin_notes' => $checkin['notes'],
            ]);

            // Determine if something is missing
            $chargerMissing = !$checkin['charger'] && $item->has_charger_checkout;
            $bagMissing = !$checkin['bag'] && $item->has_bag_checkout;

            $unit = LaptopUnit::findOrFail($item->laptop_unit_id);

            if ($chargerMissing || $bagMissing) {
                $hasMissingAssets = true;

                // Mark unit status as Incomplete
                $lostComponents = [];
                if ($chargerMissing) $lostComponents[] = 'Charger Hilang';
                if ($bagMissing) $lostComponents[] = 'Tas Hilang';
                
                $lostNotes = implode(', ', $lostComponents) . ($checkin['notes'] ? " ({$checkin['notes']})" : "");

                $unitUpdate = [
                    'status' => 'Incomplete',
                    'condition_notes' => "Dipinjam oleh {$this->loan->borrower_name} ({$this->loan->department}). Kehilangan: {$lostNotes}"
                ];
                if ($chargerMissing) {
                    $unitUpdate['has_charger'] = false;
                }
                $unit->update($unitUpdate);
            } else {
                // Return to Standby if complete
                $unit->update([
                    'status' => 'Standby',
                    'has_charger' => true,
                    'condition_notes' => $checkin['notes'] ?: $unit->condition_notes
                ]);
            }
        }

        // Update overall loan status
        $finalStatus = $hasMissingAssets ? 'Incomplete' : 'Completed';
        
        $this->loan->update([
            'actual_return_date' => $this->actual_return_date,
            'status' => $finalStatus,
        ]);

        session()->flash('message', $hasMissingAssets 
            ? 'Pengembalian laptop berhasil dicatat! Beberapa unit ditandai INCOMPLETE karena kehilangan aksesoris.' 
            : 'Pengembalian laptop berhasil dicatat secara lengkap! Semua unit kembali ke status Standby.');

        return redirect()->route('loans.list');
    }
}
