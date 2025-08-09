<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna; // Pastikan model Pengguna sudah ada
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Menangani proses login
    public function login(Request $request)
    {
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $credentials = $request->only('username', 'password');

    // Mencoba login sebagai admin (tb_admin)
    if (Auth::guard('admin')->attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard')); 
    }

    // Mencoba login sebagai pengguna (tb_pengguna)
    if (Auth::guard('pengguna')->attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::guard('pengguna')->user();
        if ($user->role === 'penyelenggara') { // Cek kolom role
            // dd($user, "GATOOOOOOOOO");
            return redirect()->intended(route('penyelenggara.dashboard'));
            // return redirect('/dashboard');
        } elseif ($user->role === 'peserta') {
            return redirect()->intended(route('pengguna.dashboard'));
        }
        // Default redirect jika role tidak terdefinisi (seharusnya tidak terjadi)
        Auth::guard('pengguna')->logout();
        return back()->withErrors(['username' => 'Peran pengguna tidak valid.']);
    }

    throw ValidationException::withMessages([
        'username' => ['Username atau password salah.'],
    ]);
}

    // Menampilkan halaman register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Menangani proses register
    public function register(Request $request)
{
    $request->validate([
        'username' => 'required|unique:tb_pengguna,username', 
        'password' => 'required|min:5|confirmed', 
        'nama' => 'required|string|max:100',
        'email' => 'required|email|unique:tb_pengguna,email', 
        'no_telpon' => 'required|string|max:15',
    ]);

    if (!preg_match('/^(PS|PN)/', $request->username)) {
        return back()->withErrors(['username' => 'Username harus diawali dengan "PS" untuk peserta atau "PN" untuk penyelenggara.'])->withInput();
    }

    $role = '';
    if (str_starts_with($request->username, 'PS')) {
        $role = 'peserta';
    } elseif (str_starts_with($request->username, 'PN')) {
        $role = 'penyelenggara';
    }

    Pengguna::create([ 
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'nama' => $request->nama,
        'email' => $request->email,
        'no_telpon' => $request->no_telpon,
        'role' => $role,
    ]);

    $roleText = ($role == 'peserta') ? 'peserta' : 'penyelenggara';
    return redirect()->route('login')->with('success', 'Registrasi sebagai ' . $roleText . ' berhasil! Silakan login.');
}

    // Logout
    public function logout(Request $request)
    {
        Auth::logout(); 
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    
public function daftarLomba(Request $request)
{
    

    $pengguna = Auth::guard('pengguna')->user();

    PendaftaranLomba::create([
        'id_lomba' => $request->id_lomba,
        'id_pengguna' => $pengguna->id_pengguna,
        'nama_penyelenggara' => $request->nama_penyelenggara,
        'email_penyelenggara' => $request->email_penyelenggara,
        'nama_lomba' => $request->nama_lomba,
        'kategori_lomba' => $request->kategori_lomba,
        'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
        'jam_pelaksanaan' => $request->jam_pelaksanaan,
        'no_rekening' => $request->no_rekening,
        'biaya_lomba' => $request->biaya_lomba,
        'bukti_pembayaran' => $request->bukti_pembayaran,
        'nama_peserta' => $pengguna->nama, 
        'email_peserta' => $pengguna->email, 
    ]);

    return redirect()->back()->with('success', 'Pendaftaran lomba berhasil!');
    }
}