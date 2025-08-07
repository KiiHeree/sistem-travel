<?php

namespace App\Livewire\Admin;

use App\Jobs\ExportUsersJob;
use App\Models\User;
use App\Models\user_profiles;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserProfileLivewire extends Component
{
    use WithFileUploads;
    public $userId, $user, $user_profile, $foto_ktp_edit;
    public $name, $email, $password, $role, $nik, $no_hp, $alamat, $tanggal_lahir, $jenis_kelamin, $foto_ktp;
    public $mode = '', $showModal = false, $exportReady = false, $isExporting;

    public function mount()
    {
        $this->getUser();
    }

    public function export()
    {
        $role = 'user';

        ExportUsersJob::dispatch($role);

        $this->exportReady = false;
        $this->isExporting = true;

        session()->flash('success', 'export sedang berjalan');
        $this->dispatch('reinitDatatable');
    }

    public function checkExportStatus()
    {
        if (Cache::get("export_done")) {
            $this->exportReady = true;

            $this->dispatch('exportReady',fileUrl: '/storage/exports/users_data_'. date('Y-m-d') .'.xlsx');

            $this->isExporting = false;
        }
    }

    public function getUser()
    {
        $this->user = User::where('role', 'user')->get();
    }

    public function openModal($mode, $id = null)
    {
        $this->mode = $mode;
        $this->showModal = true;
        if ($mode == 'create') {
            $this->resetForm();
        } elseif ($mode == 'edit' && $id) {
            $user = User::where('id', $id)->first();
            $user_profile = user_profiles::where('user_id', $id)->first();
            $this->name = $user->name;
            $this->email = $user->email;
            $this->userId = $id;
            $this->nik = $user_profile->nik;
            $this->alamat = $user_profile->alamat;
            $this->no_hp = $user_profile->no_hp;
            $this->tanggal_lahir = $user_profile->tanggal_lahir;
            $this->jenis_kelamin = $user_profile->jenis_kelamin;
            $this->foto_ktp_edit = $user_profile->foto_ktp;
        } else {
            $this->closeModal();
            session()->flash('error', 'terjadi error waktu open modal');
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->dispatch('reinitDatatable');
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->userId = '';
        $this->nik = '';
        $this->alamat = '';
        $this->no_hp = '';
        $this->tanggal_lahir = '';
        $this->jenis_kelamin = '';
        $this->foto_ktp = '';
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'nik' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'foto_ktp' => 'required',
        ]);

        $userStore = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'user',
        ]);

        if ($userStore) {
            $foto_ktp = time() . "-" . $this->foto_ktp->getClientOriginalName();
            $path = $this->foto_ktp->storeAs("foto_ktp", $foto_ktp, "public");
            $user_profile = user_profiles::create([
                'user_id' => $userStore->id,
                'nik' => $this->nik,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'tanggal_lahir' => $this->tanggal_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'foto_ktp' => $path,
            ]);

            if ($user_profile) {
                $this->closeModal();
                session()->flash('success', 'berhasil menambah user');
                $this->getUser();
            }
        }

        $this->closeModal();
        session()->flash('error', 'gagal menambah user');
        $this->getUser();
        $this->closeModal();
    }

    public function update()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required',
            'nik' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        $updateUser = User::findOrFail($this->userId);
        $password = $updateUser->password;
        if ($this->password) {
            $password = $this->password;
        }
        $updateUser->update([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $password,
        ]);

        if ($updateUser) {
            $user_profile = user_profiles::where('user_id', $this->userId)->first();
            $path = $user_profile->foto_ktp;
            if ($this->foto_ktp) {
                Storage::disk('public')->delete($user_profile->foto_ktp);
                $foto_ktp = time() . "-" . $this->foto_ktp->getClientOriginalName();
                $path = $this->foto_ktp->storeAs("foto_ktp", $foto_ktp, "public");
            }

            $user_profile->update([
                'nik' => $this->nik,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'tanggal_lahir' => $this->tanggal_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'foto_ktp' => $path,
            ]);

            if ($user_profile) {
                $this->closeModal();
                session()->flash('success', 'berhasil mengubah user');
                $this->getUser();
            }
        }

        session()->flash('error', 'gagal mengubah user');
        $this->closeModal();
        $this->getUser();
    }

    public function delete($id)
    {
        $user_profile = user_profiles::where('user_id', $id)->first();
        Storage::disk('public')->delete($user_profile->foto_ktp);
        $user_profile->delete();

        if ($user_profile) {
            $user = User::findOrFail($id);
            $user->delete();

            $this->closeModal();
            session()->flash('success', 'berhasil menghapus user');
            $this->getUser();
        } else {
            $this->closeModal();
            session()->flash('error', 'berhasil gagal user');
            $this->getUser();
        }
    }

    public function render()
    {
        return view('admin_page.user_profile')->layout('admin_page.component.app');
    }
}
