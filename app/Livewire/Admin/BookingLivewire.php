<?php

namespace App\Livewire\Admin;

use App\Models\bookings;
use App\Models\packages;
use App\Models\payments;
use App\Models\User;
use Livewire\Component;

class BookingLivewire extends Component
{
    public $bookings, $payments, $packages, $users, $showModal = false, $bookingId, $mode, $update_status;
    public $userId, $packageId, $total_people, $total_price, $status = 'pending', $payment_proof = 'waiting', $status_pay = 'waiting';
    public function mount()
    {
        $this->getBooking();
    }
    public function getBooking()
    {
        $this->bookings = bookings::all();
    }

    public function openModal($mode)
    {
        if ($mode == 'create') {
            $this->showModal = true;
            $this->users = User::where('role','user')->get();
            $this->packages = packages::all();
            $this->resetForm();
            $this->dispatch('priceTotal');
        } else {
            session()->flash('error', 'terjadi eror saat membuka modal');
        }
    }

    public function resetForm()
    {
        $this->userId = '';
        $this->packageId = '';
        $this->total_people = '';
        $this->total_price = '';
        $this->status = '';
        $this->payment_proof = '';
        $this->status_pay = '';
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->dispatch('reinitDataTable');
    }

    public function store()
    {
        $this->validate([
            'userId' => 'required',
            'packageId' => 'required',
            'total_people' => 'required',
        ]);

        $packages = packages::where('id', $this->packageId)->first();

        $store = bookings::create([
            'user_id' => $this->userId,
            'package_id' => $this->packageId,
            'total_people' => $this->total_people,
            'total_price' => $this->total_people * $packages->price_per_person,
            'status' => 'pending'
        ]);

        if ($store) {
            $pay_store = payments::create([
                'booking_id' => $store->id,
                'payment_proof' => 'cash',
                'status' => 'waiting'
            ]);

            if ($pay_store) {
                $this->dispatch('reinitDataTable');
                $this->getBooking();
                $this->closeModal();
                session()->flash('success', 'berhasil menambah data booking');
            } else {
                $this->dispatch('reinitDataTable');
                $this->getBooking();
                $this->closeModal();
                session()->flash('error', 'gagal menambah data payment');
            }
        } else {
            $this->dispatch('reinitDataTable');
            $this->closeModal();
            session()->flash('error', 'gagal menambah data booking');
        }
    }

    public function update($update_status,$id)
    {
        if ($update_status == 'paid') {
            $update = bookings::where('id', $id)->first();
            $update->update([
                'status' => $update_status,
            ]);

            if ($update) {
                $this->dispatch('reinitDataTable');
                $this->getBooking();
                session()->flash('success', 'berhasil mengubah status');
            } else {
                $this->dispatch('reinitDataTable');
                session()->flash('error', 'gagal mengubah status');
            }
        } else if ($update_status == 'approved') {
            $update = bookings::where('id', $id)->first();
            $update->update([
                'status' => $update_status,
            ]);

            if ($update) {
                $update_pay = payments::where('booking_id', $id)->first();
                $update_pay->update([
                    'status' => 'verified',
                ]);

                if ($update_pay) {
                    $this->dispatch('reinitDataTable');
                    $this->getBooking();
                    session()->flash('success', 'berhasil mengubah status');
                } else {
                    $this->dispatch('reinitDataTable');
                    $this->getBooking();
                    session()->flash('error', 'gagal mengubah status');
                }
            }
        } else if ($update_status == 'rejected') {
            $update = bookings::where('id', $id)->first();
            $update->update([
                'status' => 'done',
            ]);

            if ($update) {
                $update_pay = payments::where('booking_id', $id)->first();
                $update_pay->update([
                    'status' => $update_status,
                ]);

                if ($update_pay) {
                    $this->dispatch('reinitDataTable');
                    $this->getBooking();
                    session()->flash('success', 'berhasil mengubah status');
                } else {
                    $this->dispatch('reinitDataTable');
                    $this->getBooking();
                    session()->flash('error', 'gagal mengubah status');
                }
            }
        }
    }

    public function delete($id)
    {
        $delete_pay = payments::where('booking_id', $id)->delete();
        if ($delete_pay) {
            $delete_book = bookings::where('id', $id)->delete();
            if ($delete_book) {
                $this->dispatch('reinitDataTable');
                $this->getBooking();
                session()->flash('success', 'berhasil menghapus data booking');
            } else {
                $this->dispatch('reinitDataTable');
                $this->getBooking();
                session()->flash('error', 'gagal menghapus data booking');
            }
        } else {
            session()->flash('error', 'gagl menghapus data booking');
        }
    }
    public function render()
    {
        return view('admin_page.booking')->layout('admin_page.component.app');
    }
}
