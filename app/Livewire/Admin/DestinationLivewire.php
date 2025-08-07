<?php

namespace App\Livewire\Admin;

use App\Models\categories;
use App\Models\destinations;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class DestinationLivewire extends Component
{
    use WithFileUploads;

    public $destinationId, $destinations, $isEditMode, $category;
    public $mode = 'create'; // atau 'edit' atau 'show'
    public $destination_name, $category_id, $description, $location, $region, $destination_photo;
    public $showModal = false;


    public function mount()
    {
        $this->getDestination();
    }
    public function create()
    {
        $this->resetForm();
        $this->category = categories::all();
        $this->mode = 'create';
        $this->showModal = true;
        $this->dispatch('reinitDatatable');
    }

    public function edit($id)
    {
        $this->category = categories::all();

        $dest = destinations::findOrFail($id);
        $this->destinationId = $dest->id;
        $this->destination_name = $dest->destination_name;
        $this->category_id = $dest->category_id;
        $this->description = $dest->description;
        $this->location = $dest->location;
        $this->region = $dest->region;

        $this->mode = 'edit';
        $this->showModal = true;
        $this->dispatch('reinitDatatable');
    }
    public function show($id)
    {
        $this->category = categories::all();

        $dest = destinations::findOrFail($id);
        $this->destinationId = $dest->id;
        $this->destination_name = $dest->destination_name;
        $this->category_id = $dest->category_id;
        $this->description = $dest->description;
        $this->location = $dest->location;
        $this->region = $dest->region;
        $this->destination_photo = $dest->destination_photo;

        $this->mode = 'show';
        $this->showModal = true;
        $this->dispatch('reinitDatatable');
    }

    public function getDestination()
    {
        $this->destinations = destinations::all();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->dispatch('reinitDatatable'); // trigger JS buat reinit table
    }

    public function resetForm()
    {
        $this->destinationId = null;
        $this->destination_name = '';
        $this->category_id = '';
        $this->description = '';
        $this->location = '';
        $this->region = '';
        $this->destination_photo = '';
        $this->isEditMode = false;
    }

    public function store()
    {
        $this->validate([
            'destination_name' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'location' => 'required',
            'region' => 'required',
            'destination_photo' => 'required',
        ]);

        // photo
        $photo_name = time() . '-' . $this->destination_photo->getClientOriginalName();
        $path = $this->destination_photo->storeAs('destination_photo', $photo_name, 'public');

        $store = destinations::create([
            'destination_name' => $this->destination_name,
            'category_id' => $this->category_id,
            'description' => $this->description,
            'location' => $this->location,
            'region' => $this->region,
            'destination_photo' => $path,
        ]);

        if ($store) {
            session()->flash('success', 'Destination ditambahkan.');
            $this->resetForm();
            $this->getdestination();
            $this->dispatch('reinitDatatable');


            $this->showModal = false;
        }
        session()->flash('error', 'Destination gagal ditambahkan.');
        $this->dispatch('reinitDatatable');
    }

    public function update()
    {
        $this->validate([
            'destination_name' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'location' => 'required',
            'region' => 'required',
        ]);

        $destination = destinations::findOrFail($this->destinationId);
        $path = $destination->destination_photo;
        if ($this->destination_photo) {
            Storage::disk('public')->delete($destination->destination_photo);
            $photo_name = time() . '-' . $this->destination_photo->getClientOriginalName();
            $path = $this->destination_photo->storeAs('destination_photo', $photo_name, 'public');
        }
        $destination->update([
            'destination_name' => $this->destination_name,
            'category_id' => $this->category_id,
            'description' => $this->description,
            'location' => $this->location,
            'region' => $this->region,
            'destination_photo' => $path,
        ]);

        session()->flash('success', 'destination berhasil diupdate.');
        $this->resetForm();
        $this->getdestination();
        $this->dispatch('reinitDatatable');
        $this->showModal = false;
    }

    public function delete($id)
    {
        $destination = destinations::findOrFail($id);
        Storage::disk('public')->delete($destination->destination_photo);
        $destination->delete();

        session()->flash('success', 'destination berhasil dihapus.');
        $this->getdestination();
        $this->dispatch('reinitDatatable');
    }
    public function render()
    {
        return view('admin_page.destination')->layout('admin_page.component.app');
    }
}
