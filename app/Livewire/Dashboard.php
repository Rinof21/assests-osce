<?php

namespace App\Livewire;

use App\Models\LaptopUnit;
use App\Models\Loan;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $totalLaptops = LaptopUnit::count();
        $standbyLaptops = LaptopUnit::where('status', 'Standby')->count();
        $borrowedOsce = LaptopUnit::where('status', 'Dipinjam - OSCE')->count();
        $borrowedTendik = LaptopUnit::where('status', 'Dipinjam - Tendik')->count();
        $maintenanceLaptops = LaptopUnit::where('status', 'In Maintenance')->count();
        $incompleteLaptops = LaptopUnit::where('status', 'Incomplete')->count();

        // Get active loans
        $activeLoansQuery = Loan::with(['loanItems.laptopUnit.laptopModel', 'borrower'])
            ->whereIn('status', ['Active', 'Pending Approval']);

        // If Tendik, only show their own loans
        if (auth()->user()->hasRole('Tendik')) {
            $activeLoansQuery->where('borrower_id', auth()->id());
        }

        $activeLoans = $activeLoansQuery->orderBy('id', 'desc')->take(10)->get();

        // Prepare charts / activity metrics
        $recentActivities = Loan::with(['borrower'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'totalLaptops' => $totalLaptops,
            'standbyLaptops' => $standbyLaptops,
            'borrowedLaptops' => $borrowedOsce + $borrowedTendik,
            'maintenanceLaptops' => $maintenanceLaptops,
            'incompleteLaptops' => $incompleteLaptops,
            'activeLoans' => $activeLoans,
            'recentActivities' => $recentActivities,
        ])->layout('layouts.app');
    }
}
