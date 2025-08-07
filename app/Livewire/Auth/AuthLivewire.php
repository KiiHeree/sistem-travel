<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class AuthLivewire extends Component
{
    public $view,$password,$email;
    public function loginView()
    {
        $this->view = 'login';
    }
    public function registerView()
    {
        $this->view = 'register';
    }

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            session()->regenerate();

            return redirect()->route('dashboard');
        }

        $this->addError('email', 'Email atau password salah.');
    }


    public function register()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|same:password_confirmation',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        auth()->login($user);

        return redirect()->route('dashboard'); // ganti route sesuai view lo
    }

    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/login');
    }

    public function render()
    {
        switch ($this->view) {
            case 'register':
                return view('livewire.auth.login')->layout('livewire.layout.auth');
                break;
            case 'login':
                return view('livewire.auth.login')->layout('livewire.layout.auth');
                break;
            default:
                return view('livewire.auth.login')->layout('livewire.layout.auth');
                break;
        }
    }
}
