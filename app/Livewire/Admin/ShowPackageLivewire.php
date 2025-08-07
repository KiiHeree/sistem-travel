<?php

namespace App\Livewire\Admin;

use App\Models\package_destinations;
use App\Models\packages;
use Livewire\Component;

class ShowPackageLivewire extends Component
{
    public ?packages $package = null;
    public $package_destination;
    public function mount($id) {
        $this->package = packages::findOrFail($id);
        $this->package_destination = package_destinations::where('package_id',$id)->get();
    }
    public function render()
    {
        return view('admin_page.show-package')->layout('admin_page.component.app');
    }
}
