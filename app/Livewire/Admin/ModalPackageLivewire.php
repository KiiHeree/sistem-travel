<?php

namespace App\Livewire\Admin;

use App\Models\destinations;
use App\Models\package_destinations;
use App\Models\packages;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ModalPackageLivewire extends Component
{
    use WithFileUploads;

    public $packageId, $package = [], $isEditMode, $destination = [], $package_destination;
    public $mode; // atau 'edit' atau 'show'
    public $title, $description, $min_people, $days, $price_per_person, $package_photo;
    public $destination_id = [];
    public $showModal = false;
    #[On('openModal')]
    
    public function openModal($mode, $id = null)
    {
        if ($mode == 'create') {
            $this->resetForm(); // clear semua input
            $this->mode = $mode;
            $this->showModal = true;
            $this->destination = destinations::all();
        }

        if ($mode === 'edit' && $id) {
            $this->mode = $mode;
            $this->destination = destinations::all();
            $this->package_destination = package_destinations::where('package_id', $id)->get();

            $pack = packages::findOrFail($id);
            $this->packageId = $pack->id;
            $this->title = $pack->title;
            $this->description = $pack->description;
            $this->min_people = $pack->min_people;
            $this->days = $pack->days;
            $this->price_per_person = $pack->price_per_person;

            $this->showModal = true;
        }
    }
    // public function onDelete($id)
    // {
    //     $this->delete($id);
    // }

    public function resetForm()
    {
        $this->packageId = null;
        $this->title = '';
        $this->description = '';
        $this->min_people = '';
        $this->days = '';
        $this->price_per_person = '';
        $this->isEditMode = false;
        $this->showModal = false;
    }

    public function store()
    {
        // dd($this->destination_id);

        $this->validate([
            'title' => 'required',
            'destination_id' => 'required',
            'description' => 'required',
            'min_people' => 'required',
            'days' => 'required',
            'price_per_person' => 'required',
            'package_photo' => 'required'
        ]);

        // dd('bawah');
        // photo
        $photo_name = time() . '-' . $this->package_photo->getClientOriginalName();
        $path = $this->package_photo->storeAs('package_photo', $photo_name, 'public');

        $store = packages::create([
            'title' => $this->title,
            'description' => $this->description,
            'min_people' => $this->min_people,
            'days' => $this->days,
            'price_per_person' => $this->price_per_person,
            'package_photo' => $path,
        ]);

        // $destination_id = [$this->destination_id];

        if ($store) {
            // package destination store
            for ($i = 0; $i < count($this->destination_id); $i++) {
                $store_pd = package_destinations::create([
                    'package_id' => $store->id,
                    'destination_id' => $this->destination_id[$i]
                ]);
            }

            session()->flash('success', 'Package ditambahkan.');
            $this->resetForm();
            $this->dispatch('getpackage');
            $this->showModal = false;
        }
        session()->flash('error', 'Package gagal ditambahkan.');
    }

    public function update()
    {
        $this->validate([
            'title' => 'required',
            'destination_id' => 'required',
            'description' => 'required',
            'min_people' => 'required',
            'days' => 'required',
            'price_per_person' => 'required',
        ]);

        $package = packages::findOrFail($this->packageId);
        $path = $package->package_photo;
        if ($this->package_photo) {
            Storage::disk('public')->delete($package->package_photo);
            $photo_name = time() . '-' . $this->package_photo->getClientOriginalName();
            $path = $this->package_photo->storeAs('package_photo', $photo_name, 'public');
        }
        $package->update([
            'title' => $this->title,
            'description' => $this->description,
            'min_people' => $this->min_people,
            'days' => $this->days,
            'price_per_person' => $this->price_per_person,
            'package_photo' => $path,
        ]);

        if ($package) {
            for ($i = 0; $i < count($this->destination_id); $i++) {
                $update_pd = package_destinations::findOrFail($this->packageId);
                $update_pd->update([
                    'package_id' => $this->packageId,
                    'destination_id' => $this->destination_id[$i]
                ]);
            }
        }

        session()->flash('success', 'package berhasil diupdate.');
        $this->resetForm();
        $this->dispatch('getpackage');
        $this->showModal = false;
    }
    #[On('delete')]
    public function delete($id)
    {
        $package = packages::findOrFail($id);
        if ($package) {
            $data_package_destination = package_destinations::where('package_id', $id)->delete();
        }
        Storage::disk('public')->delete($package->package_photo);
        $package->delete();
        $this->dispatch('getpackage');
        session()->flash('success', 'package berhasil dihapus.');
    }
    public function render()
    {
        return view('admin_page.package-modal');
    }
}
