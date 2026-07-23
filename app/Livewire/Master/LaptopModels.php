<?php

namespace App\Livewire\Master;

use App\Models\LaptopModel;
use Livewire\Component;
use Livewire\WithPagination;

class LaptopModels extends Component
{
    use WithPagination;

    public $search = '';
    public $brand, $model_name, $year, $default_specs;
    public $modelId = null;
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

        $models = LaptopModel::where('brand', 'like', '%' . $this->search . '%')
            ->orWhere('model_name', 'like', '%' . $this->search . '%')
            ->orWhere('year', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.master.laptop-models', [
            'models' => $models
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
        $this->brand = '';
        $this->model_name = '';
        $this->year = '';
        $this->default_specs = '';
        $this->modelId = null;
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function store()
    {
        $this->validate([
            'brand' => 'required|string|max:255',
            'model_name' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:' . (date('Y') + 2),
            'default_specs' => 'nullable|string',
        ]);

        LaptopModel::updateOrCreate(['id' => $this->modelId], [
            'brand' => $this->brand,
            'model_name' => $this->model_name,
            'year' => $this->year,
            'default_specs' => $this->default_specs,
        ]);

        session()->flash('message', $this->modelId ? 'Seri laptop berhasil diperbarui!' : 'Seri laptop berhasil ditambahkan!');

        $this->closeModal();
    }

    public function edit($id)
    {
        $model = LaptopModel::findOrFail($id);
        $this->modelId = $id;
        $this->brand = $model->brand;
        $this->model_name = $model->model_name;
        $this->year = $model->year;
        $this->default_specs = $model->default_specs;

        $this->openModal();
    }

    public function delete($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            session()->flash('error', 'Hanya Super Admin yang dapat menghapus data seri laptop!');
            return;
        }

        LaptopModel::find($id)->delete();
        session()->flash('message', 'Seri laptop berhasil dihapus!');
    }
}
