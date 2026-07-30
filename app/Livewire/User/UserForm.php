<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UserForm extends Component
{
    public ?User $user = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'petugas';

    public function mount(?User $user = null): void
    {
        if ($user && $user->exists) {
            $this->user = $user;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->role;
        }
    }

    protected function rules(): array
    {
        $emailRule = 'required|email|unique:users,email';
        if ($this->user) {
            $emailRule .= ','.$this->user->id;
        }

        $passwordRule = $this->user ? 'nullable|string|min:6|confirmed' : 'required|string|min:6|confirmed';

        return [
            'name' => 'required|string|max:150',
            'email' => $emailRule,
            'password' => $passwordRule,
            'role' => 'required|in:admin,petugas',
        ];
    }

    public function simpan()
    {
        $data = $this->validate();

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if ($this->user) {
            $this->user->update($data);
            session()->flash('success', 'User berhasil diperbarui.');
        } else {
            User::create($data);
            session()->flash('success', 'User baru berhasil ditambahkan.');
        }

        return redirect()->route('user.index');
    }

    public function render()
    {
        return view('livewire.user.user-form');
    }
}
