<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    protected CloudinaryService $cloudinary;

    public function __construct(CloudinaryService $cloudinary)
    {
        $this->cloudinary = $cloudinary;
    }

    public function show()
    {
        $user = Auth::user();
        $works = $user->works()->published()->with('category')->latest()->paginate(12);
        return view('profile.show', compact('user', 'works'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'username' => 'required|string|min:4|max:20|alpha_dash|unique:users,username,' . $user->id,
            'bio' => 'nullable|string|max:160',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'sekolah' => 'required|string|max:100',
            'instagram' => 'nullable|string|max:100',
            'github' => 'nullable|string|max:100',
            'linkedin' => 'nullable|string|max:255',
            'behance' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
        ]);

        if ($request->boolean('remove_foto') && $user->foto_profil) {
            $this->cloudinary->delete($user->foto_profil);
            $user->foto_profil = null;
        }

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                $this->cloudinary->delete($user->foto_profil);
            }
            $user->foto_profil = $this->cloudinary->upload($request->file('foto_profil'), 'profiles');
        }

        $user->nama_lengkap = $request->nama_lengkap;
        $user->username = $request->username;
        $user->bio = $request->bio;
        $user->email = $request->email;
        $user->sekolah = $request->sekolah;
        $user->instagram = $request->instagram;
        $user->github = $request->github;
        $user->linkedin = $request->linkedin;
        $user->behance = $request->behance;
        $user->website = $request->website;
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    public function showPublicProfile($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $works = $user->works()->published()->with('category')->latest()->paginate(12);
        return view('profile.public', compact('user', 'works'));
    }
}
