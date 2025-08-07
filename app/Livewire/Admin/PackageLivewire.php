<?php

namespace App\Livewire\Admin;

use App\Models\destinations;
use App\Models\package_destinations;
use App\Models\packages;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class PackageLivewire extends Component
{
    use WithFileUploads;

    public $packageId, $package = [], $isEditMode, $destination = [], $package_destination;
    public $mode = 'create'; // atau 'edit' atau 'show'
    public $title, $destination_id = [], $description, $min_people, $days, $price_per_person, $package_photo;
    public $showModal = false;
    public $coba = null;

    #[On('getpackage')]


    public function mount()
    {
        $this->getpackage();
    }


    public function getpackage()
    {
        $this->package = packages::all();
    }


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
        return view('admin_page.package')->layout('admin_page.component.app');
    }
}
