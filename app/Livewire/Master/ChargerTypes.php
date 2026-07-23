<?php

namespace App\Livewire\Master;

use App\Models\ChargerType;
use Livewire\Component;
use Livewire\WithPagination;

class ChargerTypes extends Component
{
    use WithPagination;

    public $search = '';
    public $connector_name, $wattage, $notes;
    public $typeId = null;
    public $isModalOpen = false;

    protected $updatesQueryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Simple authorization check
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            abort(403, 'Unauthorized.');
        }

        $types = ChargerType::where('connector_name', 'like', '%' . $this->search . '%')
            ->orWhere('wattage', 'like', '%' . $this->search . '%')
            ->orWhere('notes', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.master.charger-types', [
            'types' => $types
        ])->layout('layouts.app');
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->connector_name = '';
        $this->wattage = '';
        $this->notes = '';
        $this->typeId = null;
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function store()
    {
        $this->validate([
            'connector_name' => 'required|string|max:255',
            'wattage' => 'required|integer|min:1|max:300',
            'notes' => 'nullable|string',
        ]);

        ChargerType::updateOrCreate(['id' => $this->typeId], [
            'connector_name' => $this->connector_name,
            'wattage' => $this->wattage,
            'notes' => $this->notes,
        ]);

        session()->flash('message', $this->typeId ? 'Tipe charger berhasil diperbarui!' : 'Tipe charger berhasil ditambahkan!');

        $this->closeModal();
    }

    public function edit($id)
    {
        $type = ChargerType::findOrFail($id);
        $this->typeId = $id;
        $this->connector_name = $type->connector_name;
        $this->wattage = $type->wattage;
        $this->notes = $type->notes;

        $this->openModal();
    }

    public function delete($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            session()->flash('error', 'Hanya Super Admin yang dapat menghapus data tipe charger!');
            return;
        }

        ChargerType::find($id)->delete();
        session()->flash('message', 'Tipe charger berhasil dihapus!');
    }
}
