<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    /**
     * Halaman Login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Proses Login
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
        ]);

        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {

            $request->session()->regenerate();

            return redirect()->route('home')
                ->with('success', 'Login berhasil.');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau Password salah.'
            ])
            ->withInput();
    }

    /**
     * Halaman Register
     */
    public function register()
    {
        return view('auth.register');
    }

    /**
     * Proses Register
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|min:3|max:100',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
        ], [
            'name.required'         => 'Nama wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.unique'          => 'Email sudah digunakan.',
            'password.required'     => 'Password wajib diisi.',
            'password.confirmed'    => 'Konfirmasi password tidak sama.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
    * Halaman Profile
    */
    public function profile()
    {
        return view('profile', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
    $request->validate([
        'name'  => 'required|string|min:3|max:100',
        'email' => 'required|email|max:100|unique:users,email,' . Auth::id(),
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'name.required'  => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email'    => 'Format email tidak valid.',
        'email.unique'   => 'Email sudah digunakan.',
        'photo.image'    => 'File harus berupa gambar.',
        'photo.mimes'    => 'Foto harus berformat JPG, JPEG, atau PNG.',
        'photo.max'      => 'Ukuran foto maksimal 2 MB.',
    ]);

    $user = User::findOrFail(Auth::id());

    $user->name = $request->name;
    $user->email = $request->email;

    // Upload Foto
    if ($request->hasFile('photo')) {

        // Hapus foto lama
        if ($user->photo && Storage::disk('public')->exists('profile/' . $user->photo)) {

            Storage::disk('public')->delete('profile/' . $user->photo);

        }

        $filename = time() . '_' . $request->file('photo')->getClientOriginalName();

        $request->file('photo')->storeAs(
            'profile',
            $filename,
            'public'
        );

        $user->photo = $filename;
    }

    $user->save();

    return redirect()
            ->route('profile')
            ->with('success', 'Profile berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
    $request->validate([
        'current_password' => 'required',
        'password' => 'required|min:8|confirmed',
    ],[
        'current_password.required' => 'Password lama wajib diisi.',
        'password.required' => 'Password baru wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak sama.',
    ]);

    $user = User::findOrFail(Auth::id());

    if (!Hash::check($request->current_password, $user->password)) {

        return back()->with('error', 'Password lama salah.');

    }

    if (Hash::check($request->password, $user->password)) {

        return back()->with('error', 'Password baru tidak boleh sama dengan password lama.');

    }

    $user->password = Hash::make($request->password);

    $user->save();

    return back()->with('success', 'Password berhasil diperbarui.');
    }

    /**
 * Hapus Foto Profile
 */
    public function deletePhoto()
    {
    $user = User::findOrFail(Auth::id());

    // Cek apakah user memiliki foto
    if (!$user->photo) {

        return back()->with('error', 'Foto profile belum ada.');

    }

    // Hapus file dari storage
    if (Storage::disk('public')->exists('profile/' . $user->photo)) {

        Storage::disk('public')->delete('profile/' . $user->photo);

    }

    // Kosongkan kolom photo
    $user->photo = null;

    $user->save();

    return redirect()
            ->route('profile')
            ->with('success', 'Foto profile berhasil dihapus.');
    }
}
