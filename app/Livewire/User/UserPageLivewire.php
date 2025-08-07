<?php

namespace App\Livewire\User;

use Livewire\Component;


class UserPageLivewire extends Component
{
    public function render()
    {
        return view('user_page.home')->layout('user_page.component.app');
    }
}
