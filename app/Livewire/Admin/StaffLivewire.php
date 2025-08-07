<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class StaffLivewire extends Component
{
    public $userId, $staff, $isEditMode;
    public $mode = 'create'; // atau 'edit' atau 'show'
    public $name, $email, $password, $role = 'admin';
    public $showModal = false;


    public function mount()
    {
        $this->getStaff();
    }

    public function getStaff()
    {
        $this->staff = User::where('role','admin')->get();
    }
    public function create()
    {
        $this->resetForm();
        $this->mode = 'create';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;


        $this->mode = 'edit';
        $this->showModal = true;
    }

    public function resetForm()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->isEditMode = false;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        $store = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'admin',
        ]);

        session()->flash('success', 'Staff ditambahkan.');
        $this->resetForm();
        $this->getStaff();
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
            'name' => 'required',
            'email' => 'required',
        ]);

        $user = User::findOrFail($this->userId);
        $password = '';
        if ($this->password) {
            $password = $this->password;
        } else {
            $password = $user->password;
        }

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $password,
        ]);

        session()->flash('success', 'User berhasil diupdate.');
        $this->resetForm();
        $this->getStaff();
        $this->dispatch('reinitDatatable');

        $this->showModal = false;
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        session()->flash('success', 'User berhasil dihapus.');
        // $this->emit('refreshstaff');
        $this->getStaff();
        $this->dispatch('reinitDatatable');
    }

    public function render()
    {
        return view('admin_page.staff')->layout('admin_page.component.app');
    }
}
