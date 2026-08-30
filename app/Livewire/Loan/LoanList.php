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

    // ─── EDIT MODAL STATE ───
    public $isEditModalOpen = false;
    public $editingLoanId = null;
    public $edit_borrower_name = '';
    public $edit_department = '';
    public $edit_activity_type = '';
    public $edit_event_name = '';
    public $edit_start_date = '';
    public $edit_expected_return_date = '';

    protected $updatesQueryString = ['search', 'statusFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function edit($id)
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            session()->flash('error', 'Anda tidak memiliki akses untuk mengedit peminjaman.');
            return;
        }

        $loan = Loan::findOrFail($id);
        $this->editingLoanId = $loan->id;
        $this->edit_borrower_name = $loan->borrower_name;
        $this->edit_department = $loan->department;
        $this->edit_activity_type = $loan->activity_type;
        $this->edit_event_name = $loan->event_name;
        $this->edit_start_date = $loan->start_date ? $loan->start_date->format('Y-m-d\TH:i') : '';
        $this->edit_expected_return_date = $loan->expected_return_date ? $loan->expected_return_date->format('Y-m-d\TH:i') : '';

        $this->isEditModalOpen = true;
    }

    public function updateLoan()
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            abort(403);
        }

        $this->validate([
            'edit_borrower_name'        => 'required|string|max:255',
            'edit_department'           => 'required|string|max:255',
            'edit_activity_type'        => 'required|string|max:255',
            'edit_event_name'           => 'required|string|max:255',
            'edit_start_date'           => 'required|date',
            'edit_expected_return_date' => 'required|date|after_or_equal:edit_start_date',
        ]);

        $loan = Loan::findOrFail($this->editingLoanId);
        $loan->update([
            'borrower_name'        => $this->edit_borrower_name,
            'department'           => $this->edit_department,
            'activity_type'        => $this->edit_activity_type,
            'event_name'           => $this->edit_event_name,
            'start_date'           => $this->edit_start_date,
            'expected_return_date' => $this->edit_expected_return_date,
        ]);

        session()->flash('message', 'Data transaksi peminjaman berhasil diperbarui!');
        $this->isEditModalOpen = false;
    }

    public function closeEditModal()
    {
        $this->isEditModalOpen = false;
    }

    public function render()
    {
        $query = Loan::with(['borrower', 'loanItems.laptopUnit.laptopType']);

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
