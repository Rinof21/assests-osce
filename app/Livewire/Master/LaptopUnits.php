<?php

namespace App\Livewire\Master;

use App\Models\LaptopType;
use App\Models\LaptopUnit;
use Livewire\Component;
use Livewire\WithPagination;

class LaptopUnits extends Component
{
    use WithPagination;

    // View modes: 'types' or 'units'
    public $viewMode = 'types';
    public $selectedTypeId = null;
    public $selectedTypeName = '';

    public $search = '';
    public $statusFilter = '';

    // ─── SORTING state ───
    public $sortColumn = 'asset_tag';
    public $sortDirection = 'asc';

    public $typeSortColumn = 'brand';
    public $typeSortDirection = 'asc';

    // ─── TYPE form fields ───
    public $typeId = null;
    public $type_brand = '';
    public $type_model_name = '';
    public $type_year = '';
    public $type_default_specs = '';
    public $type_charger_connector = '';
    public $type_charger_wattage = '';
    public $isTypeModalOpen = false;

    // ─── UNIT form fields ───
    public $unitId = null;
    public $unit_label_name = '';
    public $unit_asset_tag = '';
    public $unit_serial_number = '';
    public $unit_has_charger = true;
    public $unit_status = 'Standby';
    public $unit_condition_notes = '';
    public $isUnitModalOpen = false;

    // QR Code modal
    public $qrAssetTag = '';
    public $qrModelName = '';
    public $qrConnectorName = '';
    public $isQrModalOpen = false;

    protected $queryString = ['search', 'statusFilter', 'sortColumn', 'sortDirection'];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingStatusFilter() { $this->resetPage(); }

    public function sortBy($column)
    {
        if ($this->viewMode === 'types') {
            if ($this->typeSortColumn === $column) {
                $this->typeSortDirection = $this->typeSortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                $this->typeSortColumn = $column;
                $this->typeSortDirection = 'asc';
            }
        } else {
            if ($this->sortColumn === $column) {
                $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                $this->sortColumn = $column;
                $this->sortDirection = 'asc';
            }
        }
        $this->resetPage();
    }

    // ─────────────────────────────────
    // NAVIGATION
    // ─────────────────────────────────

    public function selectType($typeId)
    {
        $type = LaptopType::findOrFail($typeId);
        $this->selectedTypeId = $typeId;
        $this->selectedTypeName = $type->brand . ' ' . $type->model_name;
        $this->viewMode = 'units';
        $this->search = '';
        $this->statusFilter = '';
        $this->sortColumn = 'asset_tag';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public function backToTypes()
    {
        $this->viewMode = 'types';
        $this->selectedTypeId = null;
        $this->selectedTypeName = '';
        $this->search = '';
        $this->statusFilter = '';
        $this->resetPage();
    }

    // ─────────────────────────────────
    // RENDER
    // ─────────────────────────────────

    public function render()
    {
        $stats = [
            'totalLaptops' => LaptopUnit::count(),
            'standbyLaptops' => LaptopUnit::where('status', 'Standby')->count(),
            'borrowedLaptops' => LaptopUnit::whereIn('status', ['Dipinjam - OSCE', 'Dipinjam - Tendik'])->count(),
            'maintenanceLaptops' => LaptopUnit::where('status', 'In Maintenance')->count(),
            'incompleteLaptops' => LaptopUnit::where('status', 'Incomplete')->count(),
        ];

        if ($this->viewMode === 'types') {
            $query = LaptopType::withCount([
                'laptopUnits',
                'laptopUnits as charger_count' => fn($q) => $q->where('has_charger', true),
            ]);

            if (!empty($this->search)) {
                $query->where(function ($q) {
                    $q->where('brand', 'like', '%' . $this->search . '%')
                      ->orWhere('model_name', 'like', '%' . $this->search . '%')
                      ->orWhere('default_specs', 'like', '%' . $this->search . '%');
                });
            }

            $allowedTypeSorts = ['brand', 'model_name', 'year', 'laptop_units_count', 'charger_count'];
            $sortCol = in_array($this->typeSortColumn, $allowedTypeSorts) ? $this->typeSortColumn : 'brand';
            $sortDir = strtolower($this->typeSortDirection) === 'desc' ? 'desc' : 'asc';

            $types = $query->orderBy($sortCol, $sortDir)->paginate(15);

            return view('livewire.master.laptop-units', compact('types', 'stats'))->layout('layouts.app');
        } else {
            $query = LaptopUnit::where('laptop_type_id', $this->selectedTypeId)
                ->with('laptopType');

            if (!empty($this->search)) {
                $query->where(function ($q) {
                    $q->where('asset_tag', 'like', '%' . $this->search . '%')
                      ->orWhere('serial_number', 'like', '%' . $this->search . '%')
                      ->orWhere('label_name', 'like', '%' . $this->search . '%')
                      ->orWhere('condition_notes', 'like', '%' . $this->search . '%');
                });
            }

            if (!empty($this->statusFilter)) {
                $query->where('status', $this->statusFilter);
            }

            $allowedUnitSorts = ['asset_tag', 'label_name', 'serial_number', 'has_charger', 'status', 'condition_notes'];
            $sortCol = in_array($this->sortColumn, $allowedUnitSorts) ? $this->sortColumn : 'asset_tag';
            $sortDir = strtolower($this->sortDirection) === 'desc' ? 'desc' : 'asc';

            $units = $query->orderBy($sortCol, $sortDir)->paginate(15);
            $selectedType = LaptopType::find($this->selectedTypeId);

            return view('livewire.master.laptop-units', compact('units', 'selectedType', 'stats'))->layout('layouts.app');
        }
    }

    // ─────────────────────────────────
    // TYPE CRUD
    // ─────────────────────────────────

    public function createType()
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            $this->dispatch('notify-error', 'Anda tidak memiliki akses untuk menambah jenis laptop.');
            return;
        }
        $this->resetTypeFields();
        $this->isTypeModalOpen = true;
    }

    public function editType($id)
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            $this->dispatch('notify-error', 'Anda tidak memiliki akses untuk mengedit jenis laptop.');
            return;
        }
        $type = LaptopType::findOrFail($id);
        $this->typeId = $id;
        $this->type_brand = $type->brand;
        $this->type_model_name = $type->model_name;
        $this->type_year = $type->year;
        $this->type_default_specs = $type->default_specs;
        $this->type_charger_connector = $type->charger_connector;
        $this->type_charger_wattage = $type->charger_wattage;
        $this->isTypeModalOpen = true;
    }

    public function storeType()
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) abort(403);

        $this->validate([
            'type_brand'             => 'required|string|max:255',
            'type_model_name'        => 'required|string|max:255',
            'type_year'              => 'required|integer|min:2000|max:' . (date('Y') + 2),
            'type_default_specs'     => 'nullable|string',
            'type_charger_connector' => 'required|string|max:255',
            'type_charger_wattage'   => 'required|integer|min:1',
        ]);

        LaptopType::updateOrCreate(['id' => $this->typeId], [
            'brand'             => $this->type_brand,
            'model_name'        => $this->type_model_name,
            'year'              => $this->type_year,
            'default_specs'     => $this->type_default_specs,
            'charger_connector' => $this->type_charger_connector,
            'charger_wattage'   => $this->type_charger_wattage,
        ]);

        session()->flash('message', $this->typeId ? 'Jenis laptop berhasil diperbarui!' : 'Jenis laptop berhasil ditambahkan!');
        $this->isTypeModalOpen = false;
        $this->resetTypeFields();
    }

    public function deleteType($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            $this->dispatch('notify-error', 'Hanya Super Admin yang dapat menghapus jenis laptop!');
            return;
        }
        $type = LaptopType::findOrFail($id);
        // cascadeOnDelete will handle units
        $type->delete();
        session()->flash('message', 'Jenis laptop dan semua unitnya berhasil dihapus!');
    }

    public function closeTypeModal()
    {
        $this->isTypeModalOpen = false;
        $this->resetTypeFields();
    }

    private function resetTypeFields()
    {
        $this->typeId = null;
        $this->type_brand = '';
        $this->type_model_name = '';
        $this->type_year = '';
        $this->type_default_specs = '';
        $this->type_charger_connector = '';
        $this->type_charger_wattage = '';
    }

    // ─────────────────────────────────
    // UNIT CRUD
    // ─────────────────────────────────

    public function createUnit()
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            $this->dispatch('notify-error', 'Anda tidak memiliki akses untuk menambah unit laptop.');
            return;
        }
        $this->resetUnitFields();

        // Auto-generate asset tag
        $latest = LaptopUnit::orderBy('id', 'desc')->first();
        if ($latest) {
            preg_match('/LTP-(\d+)-(\d+)/', $latest->asset_tag, $matches);
            if (count($matches) === 3) {
                $yr = $matches[1];
                $nextNum = str_pad((int)$matches[2] + 1, 3, '0', STR_PAD_LEFT);
                $this->unit_asset_tag = "LTP-{$yr}-{$nextNum}";
            } else {
                $this->unit_asset_tag = 'LTP-' . date('Y') . '-001';
            }
        } else {
            $this->unit_asset_tag = 'LTP-' . date('Y') . '-001';
        }

        $this->isUnitModalOpen = true;
    }

    public function editUnit($id)
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) {
            $this->dispatch('notify-error', 'Anda tidak memiliki akses untuk mengedit unit laptop.');
            return;
        }
        $unit = LaptopUnit::findOrFail($id);
        $this->unitId = $id;
        $this->unit_label_name = $unit->label_name;
        $this->unit_asset_tag = $unit->asset_tag;
        $this->unit_serial_number = $unit->serial_number;
        $this->unit_has_charger = (bool)$unit->has_charger;
        $this->unit_status = $unit->status;
        $this->unit_condition_notes = $unit->condition_notes;
        $this->isUnitModalOpen = true;
    }

    public function storeUnit()
    {
        if (!auth()->user()->hasRole(['Super Admin', 'Staff IT'])) abort(403);

        $this->validate([
            'unit_label_name'     => 'nullable|string|max:255|unique:laptop_units,label_name,' . $this->unitId,
            'unit_asset_tag'      => 'required|string|max:255|unique:laptop_units,asset_tag,' . $this->unitId,
            'unit_serial_number'  => 'required|string|max:255|unique:laptop_units,serial_number,' . $this->unitId,
            'unit_has_charger'    => 'boolean',
            'unit_status'         => 'required|string',
            'unit_condition_notes' => 'nullable|string',
        ]);

        LaptopUnit::updateOrCreate(['id' => $this->unitId], [
            'laptop_type_id'   => $this->selectedTypeId,
            'label_name'       => $this->unit_label_name ?: null,
            'asset_tag'        => $this->unit_asset_tag,
            'serial_number'    => $this->unit_serial_number,
            'has_charger'      => $this->unit_has_charger,
            'status'           => $this->unit_status,
            'condition_notes'  => $this->unit_condition_notes,
        ]);

        session()->flash('message', $this->unitId ? 'Unit laptop berhasil diperbarui!' : 'Unit laptop berhasil ditambahkan!');
        $this->isUnitModalOpen = false;
        $this->resetUnitFields();
    }

    public function deleteUnit($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            $this->dispatch('notify-error', 'Hanya Super Admin yang dapat menghapus unit laptop!');
            return;
        }
        LaptopUnit::find($id)->delete();
        session()->flash('message', 'Unit laptop berhasil dihapus!');
    }

    public function closeUnitModal()
    {
        $this->isUnitModalOpen = false;
        $this->resetUnitFields();
    }

    private function resetUnitFields()
    {
        $this->unitId = null;
        $this->unit_label_name = '';
        $this->unit_asset_tag = '';
        $this->unit_serial_number = '';
        $this->unit_has_charger = true;
        $this->unit_status = 'Standby';
        $this->unit_condition_notes = '';
    }

    // ─────────────────────────────────
    // QR CODE
    // ─────────────────────────────────

    public function showQrModal($id)
    {
        $unit = LaptopUnit::with('laptopType')->findOrFail($id);
        $this->qrAssetTag = $unit->asset_tag;
        $this->qrModelName = ($unit->label_name ? $unit->label_name . ' - ' : '')
            . $unit->laptopType->brand . ' ' . $unit->laptopType->model_name;
        $this->qrConnectorName = $unit->laptopType->charger_connector . ' (' . $unit->laptopType->charger_wattage . 'W)';
        $this->isQrModalOpen = true;
    }

    public function closeQrModal()
    {
        $this->isQrModalOpen = false;
    }
}
