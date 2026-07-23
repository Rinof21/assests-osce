<?php

namespace App\Livewire\Loan;

use App\Models\User;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\LaptopUnit;
use Livewire\Component;

class LoanCreate extends Component
{
    // Borrower Info
    public $borrower_id;
    public $borrower_name;
    public $department;
    
    // Event Info
    public $activity_type = 'OSCE Regular Semester';
    public $event_name;
    public $start_date;
    public $expected_return_date;

    // Selected Laptops and their Handover Checklists
    // Format: [ laptop_id => [ 'charger' => true, 'bag' => true, 'notes' => '' ] ]
    public $selectedLaptops = [];

    public function mount()
    {
        $this->start_date = date('Y-m-d\TH:i');
        $this->expected_return_date = date('Y-m-d\TH:i', strtotime('+1 day'));

        // If Tendik, auto-fill borrower info
        if (auth()->user()->hasRole('Tendik')) {
            $this->borrower_id = auth()->id();
            $this->borrower_name = auth()->user()->name;
            $this->department = 'Fakultas / Unit'; // Default
        }
    }

    public function render()
    {
        $users = User::all();
        // Only allow borrowing standby laptops
        $availableLaptops = LaptopUnit::with(['laptopModel', 'chargerType'])
            ->where('status', 'Standby')
            ->orderBy('asset_tag', 'asc')
            ->get();

        return view('livewire.loan.loan-create', [
            'users' => $users,
            'availableLaptops' => $availableLaptops,
        ])->layout('layouts.app');
    }

    public function updatedBorrowerId($value)
    {
        if ($value) {
            $selectedUser = User::find($value);
            if ($selectedUser) {
                $this->borrower_name = $selectedUser->name;
            }
        } else {
            $this->borrower_name = '';
        }
    }

    public function toggleLaptop($laptopId)
    {
        if (isset($this->selectedLaptops[$laptopId])) {
            unset($this->selectedLaptops[$laptopId]);
        } else {
            // Initial checklists default to true (Ada charger, Ada tas)
            $this->selectedLaptops[$laptopId] = [
                'charger' => true,
                'bag' => true,
                'notes' => ''
            ];
        }
    }

    public function submit()
    {
        $this->validate([
            'borrower_name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'activity_type' => 'required|string',
            'event_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'expected_return_date' => 'required|date|after:start_date',
            'selectedLaptops' => 'required|array|min:1',
        ], [
            'selectedLaptops.required' => 'Anda harus memilih minimal 1 laptop untuk dipinjam.',
            'selectedLaptops.min' => 'Anda harus memilih minimal 1 laptop untuk dipinjam.',
            'expected_return_date.after' => 'Tanggal pengembalian harus setelah tanggal pinjam.',
        ]);

        // Determine initial loan status and laptop unit status based on role
        $role = auth()->user()->roles->pluck('name')->first();
        
        $loanStatus = 'Active';
        if ($role === 'Tendik') {
            $loanStatus = 'Pending Approval';
        }

        // Create the Loan
        $loan = Loan::create([
            'borrower_id' => $this->borrower_id ?: (auth()->user()->hasRole('Tendik') ? auth()->id() : null),
            'borrower_name' => $this->borrower_name,
            'department' => $this->department,
            'activity_type' => $this->activity_type,
            'event_name' => $this->event_name,
            'start_date' => $this->start_date,
            'expected_return_date' => $this->expected_return_date,
            'status' => $loanStatus,
        ]);

        // Determine new laptop unit status based on activity
        $activityLower = strtolower($this->activity_type);
        $newUnitStatus = 'Dipinjam - Tendik';
        if (str_contains($activityLower, 'osce')) {
            $newUnitStatus = 'Dipinjam - OSCE';
        }

        // Add Loan Items and update unit statuses (if active immediately)
        foreach ($this->selectedLaptops as $laptopId => $checklist) {
            $unit = LaptopUnit::findOrFail($laptopId);
            
            // Create item record
            LoanItem::create([
                'loan_id' => $loan->id,
                'laptop_unit_id' => $laptopId,
                'has_charger_checkout' => $checklist['charger'],
                'has_bag_checkout' => $checklist['bag'],
                'checkout_notes' => $checklist['notes'],
            ]);

            // If immediately active (IT Staff/Super Admin), change unit status
            if ($loanStatus === 'Active') {
                $unit->update([
                    'status' => $newUnitStatus,
                    'condition_notes' => $checklist['notes'] ?: $unit->condition_notes
                ]);
            }
        }

        if ($loanStatus === 'Pending Approval') {
            session()->flash('message', 'Pengajuan peminjaman berhasil dibuat! Silakan hubungi IT Leader / Super Admin untuk persetujuan.');
        } else {
            session()->flash('message', 'Peminjaman berhasil dibuat dan dicatat! Laptop ter-checkout.');
        }

        return redirect()->route('loans.list');
    }
}
