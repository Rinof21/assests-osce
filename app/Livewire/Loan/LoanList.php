<?php

namespace App\Livewire\Loan;

use App\Models\Loan;
use App\Models\LaptopUnit;
use Livewire\Component;
use Livewire\WithPagination;

class LoanList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    protected $updatesQueryString = ['search', 'statusFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Loan::with(['borrower', 'loanItems.laptopUnit.laptopModel']);

        // Search filter
        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('borrower_name', 'like', '%' . $this->search . '%')
                  ->orWhere('department', 'like', '%' . $this->search . '%')
                  ->orWhere('activity_type', 'like', '%' . $this->search . '%')
                  ->orWhere('event_name', 'like', '%' . $this->search . '%');
            });
        }

        // Status filter
        if (!empty($this->statusFilter)) {
            $query->where('status', $this->statusFilter);
        }

        // If Tendik, they can only view their own loans
        if (auth()->user()->hasRole('Tendik')) {
            $query->where('borrower_id', auth()->id());
        }

        $loans = $query->orderBy('id', 'desc')->paginate(10);

        return view('livewire.loan.loan-list', [
            'loans' => $loans
        ])->layout('layouts.app');
    }

    public function approve($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            session()->flash('error', 'Hanya Super Admin yang dapat menyetujui peminjaman!');
            return;
        }

        $loan = Loan::with('loanItems.laptopUnit')->findOrFail($id);

        if ($loan->status !== 'Pending Approval') {
            session()->flash('error', 'Peminjaman sudah disetujui atau sudah selesai.');
            return;
        }

        // Determine laptop status based on activity
        // Activity classification: OSCE is Ujian, workshop/rapat/akreditasi is Tendik
        $activityLower = strtolower($loan->activity_type);
        $newUnitStatus = 'Dipinjam - Tendik';
        if (str_contains($activityLower, 'osce')) {
            $newUnitStatus = 'Dipinjam - OSCE';
        }

        // Check if any of the units are not standby anymore
        foreach ($loan->loanItems as $item) {
            if ($item->laptopUnit->status !== 'Standby') {
                session()->flash('error', "Gagal menyetujui! Unit laptop {$item->laptopUnit->asset_tag} sedang dalam status: {$item->laptopUnit->status}.");
                return;
            }
        }

        // Update loan status
        $loan->update(['status' => 'Active']);

        // Update units status
        foreach ($loan->loanItems as $item) {
            $item->laptopUnit->update(['status' => $newUnitStatus]);
        }

        session()->flash('message', 'Peminjaman berhasil disetujui! Status unit laptop terupdate.');
    }

    public function delete($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            session()->flash('error', 'Hanya Super Admin yang dapat menghapus data peminjaman!');
            return;
        }

        $loan = Loan::findOrFail($id);

        // If loan was active, restore units to Standby
        if ($loan->status === 'Active') {
            foreach ($loan->loanItems as $item) {
                $item->laptopUnit->update(['status' => 'Standby']);
            }
        }

        $loan->delete();
        session()->flash('message', 'Peminjaman berhasil dihapus!');
    }
}
