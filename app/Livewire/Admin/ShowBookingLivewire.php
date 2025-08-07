<?php

namespace App\Livewire\Admin;

use App\Models\bookings;
use App\Models\payments;
use Livewire\Component;

class ShowBookingLivewire extends Component
{
    public $bookings,$payments;
    public function mount($id){
        $this->getBookingDetail($id);
    }

    public function getBookingDetail($id){
        $this->bookings = bookings::where('id',$id)->first();
        $this->payments = payments::where('booking_id',$id)->first();
    }
    public function render()
    {
        return view('admin_page.booking_show')->layout('admin_page.component.app');
    }
}
