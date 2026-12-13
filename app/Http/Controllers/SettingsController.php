<?php

namespace App\Http\Controllers;

use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('settings.index', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function destroyAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user()->load('works.images');

        if ($user->role === 'admin') {
            return back()->with('error', 'Akun admin tidak dapat dihapus sendiri. Hubungi admin lain.');
        }

        if (! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password tidak sesuai.']);
        }

        $cloudinary = app(CloudinaryService::class);

        foreach ($user->works as $work) {
            $cloudinary->delete($work->file_karya);
            if ($work->thumbnail !== $work->file_karya) {
                $cloudinary->delete($work->thumbnail);
            }
            foreach ($work->images as $image) {
                $cloudinary->delete($image->image_path);
            }
        }

        if ($user->foto_profil) {
            $cloudinary->delete($user->foto_profil);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Akun Anda berhasil dihapus.');
    }
}
