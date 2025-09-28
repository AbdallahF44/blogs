<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Mary\Traits\Toast;

#[Title('Login')]
class LoginForm extends Component
{
    use Toast;
    public $email, $password;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();
            return redirect()->intended(default: '/posts');
        }
        $this->error("Email or Password not found!", 'Try Again!', position: 'toast-top');
        session()->flash('error', 'Email or Password not found!');
    }
    public function mount()
    {
        // if (auth()->check()) {
        //     return redirect('/home');
        // }
        if (Auth::check()) {
            return redirect('/posts');
        }
    }
    public function render()
    {

        return view('livewire.auth.login-form');
    }
}
