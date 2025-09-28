<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;

#[Title('Register')]
class RegisterForm extends Component
{
    use WithFileUploads;
    public $name, $email, $password, $password_confirmation, $image;

    public function register()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'image' => ['nullable', 'image'],
        ]);

        if ($this->image) {
            $image = $this->image->store('users', 'public');
        } else {
            $image = '';
        }
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'image' => $image,
        ]);

        Auth::login($user);

        return redirect('/posts');
    }
    public function mount()
    {
        if (Auth::check()) {
            return redirect('/posts');
        }
    }
    public function render()
    {
        return view('livewire.auth.register-form');
    }
}
