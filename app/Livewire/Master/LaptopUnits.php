<?php

namespace App\Livewire\Master;

use App\Models\LaptopUnit;
use App\Models\LaptopModel;
use App\Models\ChargerType;
use Livewire\Component;
use Livewire\WithPagination;

class LaptopUnits extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $laptop_model_id, $charger_type_id, $asset_tag, $serial_number, $status = 'Standby', $condition_notes;
    public $unitId = null;
    public $isModalOpen = false;

    // QR Code modal fields
    public $qrAssetTag = '';
    public $qrModelName = '';
    public $qrConnectorName = '';
    public $isQrModalOpen = false;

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
        $query = LaptopUnit::with(['laptopModel', 'chargerType']);

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('asset_tag', 'like', '%' . $this->search . '%')
                  ->orWhere('serial_number', 'like', '%' . $this->search . '%')
                  ->orWhere('condition_notes', 'like', '%' . $this->search . '%')
                  ->orWhereHas('laptopModel', function($sub) {
                      $sub->where('brand', 'like', '%' . $this->search . '%')
                          ->orWhere('model_name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('chargerType', function($sub) {
                      $sub->where('connector_name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if (!empty($this->statusFilter)) {
            $query->where('status', $this->statusFilter);
        }

        $units = $query->orderBy('asset_tag', 'asc')->paginate(10);
        $models = LaptopModel::all();
        $chargers = ChargerType::all();

        return view('livewire.master.laptop-units', [
            'units' => $units,
            'models' => $models,
            'chargers' => $chargers,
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
        $this->laptop_model_id = '';
        $this->charger_type_id = '';
        $this->asset_tag = '';
        $this->serial_number = '';
        $this->status = 'Standby';
        $this->condition_notes = '';
        $this->unitId = null;
    }

    public function create()
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk menambahkan unit laptop.');
            return;
        }
        $this->resetInputFields();
        // Auto generate asset tag recommendation if possible
        $latest = LaptopUnit::orderBy('id', 'desc')->first();
        if ($latest) {
            // E.g. LTP-2019-013 -> extract number and increment
            preg_match('/LTP-(\d+)-(\d+)/', $latest->asset_tag, $matches);
            if (count($matches) === 3) {
                $year = $matches[1];
                $nextNum = str_pad((int)$matches[2] + 1, 3, '0', STR_PAD_LEFT);
                $this->asset_tag = "LTP-{$year}-{$nextNum}";
            } else {
                $this->asset_tag = 'LTP-' . date('Y') . '-001';
            }
        } else {
            $this->asset_tag = 'LTP-' . date('Y') . '-001';
        }
        $this->openModal();
    }

    public function store()
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            abort(403, 'Unauthorized.');
        }

        $this->validate([
            'laptop_model_id' => 'required|exists:laptop_models,id',
            'charger_type_id' => 'required|exists:charger_types,id',
            'asset_tag' => 'required|string|max:255|unique:laptop_units,asset_tag,' . $this->unitId,
            'serial_number' => 'required|string|max:255|unique:laptop_units,serial_number,' . $this->unitId,
            'status' => 'required|string',
            'condition_notes' => 'nullable|string',
        ]);

        LaptopUnit::updateOrCreate(['id' => $this->unitId], [
            'laptop_model_id' => $this->laptop_model_id,
            'charger_type_id' => $this->charger_type_id,
            'asset_tag' => $this->asset_tag,
            'serial_number' => $this->serial_number,
            'status' => $this->status,
            'condition_notes' => $this->condition_notes,
        ]);

        session()->flash('message', $this->unitId ? 'Unit laptop berhasil diperbarui!' : 'Unit laptop berhasil ditambahkan!');

        $this->closeModal();
    }

    public function edit($id)
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            session()->flash('error', 'Anda tidak memiliki hak akses untuk mengedit unit laptop.');
            return;
        }
        $unit = LaptopUnit::findOrFail($id);
        $this->unitId = $id;
        $this->laptop_model_id = $unit->laptop_model_id;
        $this->charger_type_id = $unit->charger_type_id;
        $this->asset_tag = $unit->asset_tag;
        $this->serial_number = $unit->serial_number;
        $this->status = $unit->status;
        $this->condition_notes = $unit->condition_notes;

        $this->openModal();
    }

    public function showQrModal($id)
    {
        $unit = LaptopUnit::with(['laptopModel', 'chargerType'])->findOrFail($id);
        $this->qrAssetTag = $unit->asset_tag;
        $this->qrModelName = $unit->laptopModel->brand . ' ' . $unit->laptopModel->model_name;
        $this->qrConnectorName = $unit->chargerType->connector_name . ' (' . $unit->chargerType->wattage . 'W)';
        $this->isQrModalOpen = true;
    }

    public function closeQrModal()
    {
        $this->isQrModalOpen = false;
    }

    public function delete($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            session()->flash('error', 'Hanya Super Admin yang dapat menghapus unit laptop!');
            return;
        }

        LaptopUnit::find($id)->delete();
        session()->flash('message', 'Unit laptop berhasil dihapus!');
    }
}
