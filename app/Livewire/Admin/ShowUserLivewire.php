<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\user_profiles;
use Livewire\Component;

class ShowUserLivewire extends Component
{
    public $user_profile,$user;
    public function  mount($id) {
        $this->user_profile = user_profiles::where('user_id',$id)->first();
        $this->user = User::findOrFail($id);
    }
    public function render()
    {
        return view('admin_page.user_profile_show')->layout('admin_page.component.app');
    }
}
