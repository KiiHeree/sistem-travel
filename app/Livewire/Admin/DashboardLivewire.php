<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class DashboardLivewire extends Component
{
    public function render()
    {
        return view('admin_page.dashboard')->layout('admin_page.component.app');
    }
}
