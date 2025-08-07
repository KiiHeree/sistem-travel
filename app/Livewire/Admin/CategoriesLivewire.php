<?php

namespace App\Livewire\Admin;

use App\Models\categories;
use Livewire\Component;

class CategoriesLivewire extends Component
{
    public $categoriId, $categories;
    public $mode = 'create'; // atau 'edit' atau 'show'
    public $categori_name;
    public $showModal = false;


    public function mount()
    {
        $this->getCategori();
    }

    public function getCategori()
    {
        $this->categories = categories::all();
    }
    public function create()
    {
        $this->resetForm();
        $this->mode = 'create';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $cat = categories::findOrFail($id);
        $this->categoriId = $cat->id;
        $this->categori_name = $cat->categori_name;


        $this->mode = 'edit';
        $this->showModal = true;
    }

    public function resetForm()
    {
        $this->categoriId = null;
        $this->categori_name = '';
    }

    public function store()
    {
        $this->validate([
            'categori_name' => 'required'
        ]);

        $store = categories::create([
            'categori_name' => $this->categori_name,
        ]);

        session()->flash('success', 'Category ditambahkan.');
        $this->resetForm();
        $this->getCategori();
        $this->dispatch('reinitDatatable');
        $this->showModal = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->dispatch('reinitDatatable'); // trigger JS buat reinit table
    }
    public function update()
    {
        $this->validate([
            'categori_name' => 'required'
        ]);

        $category = categories::findOrFail($this->categoriId);
        $category->update([
            'categori_name' => $this->categori_name,
        ]);

        session()->flash('success', 'Categori berhasil diupdate.');
        // $this->emit('refreshCategories');
        $this->resetForm();
        $this->getCategori();
        $this->dispatch('reinitDatatable');

        $this->showModal = false;
    }

    public function delete($id)
    {
        $category = categories::findOrFail($id);
        $category->delete();

        session()->flash('success', 'Categori berhasil dihapus.');
        // $this->emit('refreshCategories');
        $this->getCategori();
        $this->dispatch('reinitDatatable');
    }

    public function render()
    {
        return view('admin_page.categories')->layout('admin_page.component.app');
    }
}
