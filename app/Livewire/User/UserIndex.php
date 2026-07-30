<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UserIndex extends Component
{
    public function hapus(int $id): void
    {
        if ($id === Auth::id()) {
            session()->flash('error', 'Tidak bisa menghapus akun yang sedang login.');

            return;
        }

        User::findOrFail($id)->delete();
        session()->flash('success', 'User berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.user.user-index', [
            'daftarUser' => User::orderBy('name')->get(),
        ]);
    }
}
