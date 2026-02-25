<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
{
    $user = Auth::user();
    return view('profil', compact('user'));
}

public function edit()
{
    $user = Auth::user();
    return view('edit_profil', compact('user'));
}
    public function update(Request $request)
    {
        $user = Auth::user();

        $profileData = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('avatars', 'public');
            $profileData['photo'] = '/storage/' . $path;
        }

        $user->update($profileData);

        if ($request->filled('password')) {
            $passwordData = $request->validate([
                'current_password' => 'required',
                'password' => 'required|string|min:8|confirmed',
            ]);

            if (! Hash::check($passwordData['current_password'], $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Password verifikasi tidak cocok']);
            }

            $user->password = Hash::make($passwordData['password']);
            $user->save();

            return redirect()->route('profil')->with('password_success', 'Profil dan Password berhasil diperbarui.');
        }

        return redirect()->route('profil')->with('success_toast', 'Profil berhasil diperbarui!');
}
}