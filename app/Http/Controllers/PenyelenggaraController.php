<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Lomba;
use App\Models\KategoriLomba;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class PenyelenggaraController extends Controller
{
    public function index()
    {
        $organizer = Auth::guard('pengguna')->user(); // Menggunakan guard pengguna
        
        $lombaTersedia = Lomba::where('status_lomba', 'Diterima')->orderBy('tanggal_pelaksanaan', 'desc')->get();
        // Jika lomba memiliki relasi ke penyelenggara (misal kolom id_pengguna di tb_lomba)
        // $lombaTersedia = Lomba::where('id_pengguna_penyelenggara', $organizer->id_pengguna)->orderBy('tanggal_pelaksanaan', 'desc')->get();
        $kategoriLomba = KategoriLomba::all();

        return view('penyelenggara.dashboard', compact('organizer', 'lombaTersedia', 'kategoriLomba'));
    }

    public function tentangKami()
    {
        $organizer = Auth::guard('pengguna')->user();
        return view('penyelenggara.tentang-kami', compact('organizer'));
    }

    public function kontak()
    {
        $organizer = Auth::guard('pengguna')->user();
        return view('penyelenggara.kontak', compact('organizer'));
    }

    public function createLombaForm()
    {
        $organizer = Auth::guard('pengguna')->user(); // Atau Auth::guard('admin')->user() sesuai setup Anda untuk Penyelenggara
        $kategoriLombaList = KategoriLomba::all(); // Ambil semua kategori untuk dropdown

        return view('penyelenggara.tambah-lomba', compact('organizer', 'kategoriLombaList'));
    }
    public function showProfileForm()
    {
        $organizer = Auth::guard('pengguna')->user(); 

        return view('penyelenggara.profile', compact('organizer'));
    }

    public function showLombaDetail($id_lomba)
    {
        $organizer = Auth::guard('pengguna')->user();
        $lomba = Lomba::findOrFail($id_lomba);

        // Ke depannya, Anda mungkin ingin menambahkan pengecekan
        // apakah $organizer ini adalah pemilik/pembuat $lomba tersebut
        // jika hanya penyelenggara tertentu yang boleh melihat detail lombanya sendiri.

        return view('penyelenggara.detail-lomba', compact('organizer', 'lomba'));
    }

    public function storeLomba(Request $request)
    {
        // 1. Validasi data input dari form
        $validatedData = $request->validate([
            'nama_lomba' => 'required|string|max:255',
            'kategori_lomba' => 'required|string|max:255', // Atau validasi exists jika dari tabel kategori
            'nama_penyelenggara' => 'required|string|max:255',
            'email_penyelenggara' => 'required|email|max:255',
            'tanggal_pelaksanaan' => 'required|date|after_or_equal:today',
            'jam_pelaksanaan' => 'required', // Format H:i
            'no_rekening' => 'required|string|max:50', // Ubah ke string jika bisa mengandung karakter non-numerik
            'biaya_lomba' => 'required|numeric|min:0',
            'status_lomba' => 'required|in:Pending,Diterima', // Sesuaikan dengan pilihan status Anda
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Gambar opsional, maks 2MB
        ], [
            // Pesan error kustom jika diperlukan
            'nama_lomba.required' => 'Nama lomba wajib diisi.',
            'tanggal_pelaksanaan.after_or_equal' => 'Tanggal pelaksanaan tidak boleh tanggal yang sudah lalu.',
            // ... pesan lainnya ...
        ]);

        $gambarPath = null;
        // 2. Handle upload gambar jika ada
        if ($request->hasFile('gambar')) {
            // Membuat nama file unik
            $originalName = pathinfo($request->file('gambar')->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $request->file('gambar')->getClientOriginalExtension();
            $safeLombaName = Str::slug($validatedData['nama_lomba']);
            $fileName = time() . '_' . $safeLombaName . '.' . $extension;

            // Simpan file di storage/app/public/lomba_gambar
            // Mengembalikan path seperti 'lomba_gambar/namafileunik.jpg'
            $gambarPath = $request->file('gambar')->storeAs('lomba_gambar', $fileName, 'public');
        }

        // 3. Dapatkan ID penyelenggara yang sedang login
        //    (Asumsi Penyelenggara login via guard 'pengguna' dan memiliki kolom 'id_pengguna')
        $organizer = Auth::guard('pengguna')->user(); 

        // 4. Simpan data lomba baru ke database
        Lomba::create([
            'id_penyelenggara' => $organizer->id_pengguna,
            'nama_lomba' => $validatedData['nama_lomba'],
            'kategori_lomba' => $validatedData['kategori_lomba'],
            'nama_penyelenggara' => $validatedData['nama_penyelenggara'], // Bisa juga diambil dari $organizer->nama jika penyelenggara event = penyelenggara akun
            'email_penyelenggara' => $validatedData['email_penyelenggara'], // Bisa juga dari $organizer->email
            'tanggal_pelaksanaan' => $validatedData['tanggal_pelaksanaan'],
            'jam_pelaksanaan' => $validatedData['jam_pelaksanaan'],
            'no_rekening' => $validatedData['no_rekening'],
            'biaya_lomba' => $validatedData['biaya_lomba'],
            'status_lomba' => $validatedData['status_lomba'],
            'gambar' => $gambarPath,
            // Jika Anda ingin mencatat siapa yang membuat lomba:
            // 'id_admin_pembuat' => $organizer->id_pengguna, // Anda perlu menambahkan kolom ini di tb_lomba dan model Lomba jika ingin ini
        ]);

        // 5. Redirect dengan pesan sukses
        return redirect()->route('penyelenggara.dashboard')->with('success', 'Lomba "' . $validatedData['nama_lomba'] . '" berhasil ditambahkan!');
    }
    public function updateProfile(Request $request)
    {
        $organizer = Auth::guard('pengguna')->user(); // Dapatkan penyelenggara yang login

        if ($request->hasFile('profile_picture')) {
            // Hapus gambar lama jika ada
            if ($organizer->profile_picture) {
                // Sekarang Storage::disk akan dikenali
                Storage::disk('public')->delete($organizer->profile_picture);
            }
        }
        // Validasi data input
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            // Pastikan email unik, dengan mengabaikan ID pengguna saat ini
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('tb_pengguna', 'email')->ignore($organizer->id_pengguna, 'id_pengguna')
            ],
            'no_telpon' => 'required|string|max:15',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Gambar opsional
            // Jika Anda mengizinkan update password, tambahkan validasi password di sini
            // 'password' => 'nullable|min:5|confirmed',
        
        ]);

        // Update data organizer
        $organizer->nama = $validatedData['nama'];
        $organizer->email = $validatedData['email'];
        $organizer->no_telpon = $validatedData['no_telpon'];

        // Handle upload gambar profil jika ada yang baru
        if ($request->hasFile('profile_picture')) {
            // Hapus gambar lama jika ada
            if ($organizer->profile_picture) {
                Storage::disk('public')->delete($organizer->profile_picture);
            }
            // Simpan gambar baru dan dapatkan path-nya
            // Path yang disimpan akan relatif terhadap 'storage/app/public/'
            // Misalnya: 'profile_pictures_penyelenggara/namafileunik.jpg' atau 'profile_pictures/namafileunik.jpg'
            $path = $request->file('profile_picture')->store('profile_pictures', 'public'); // Sesuaikan nama folder jika perlu
            $organizer->profile_picture = $path;
        }

        // Jika ada update password
        // if (!empty($request->password)) {
        //     $organizer->password = Hash::make($request->password);
        // }

        $organizer->save(); // Simpan perubahan ke database

        return redirect()->route('penyelenggara.profile')->with('success', 'Profil berhasil diperbarui!');
    }

    
    public function showLombaByKategori(string $kategori)
    {
        $organizer = Auth::guard('pengguna')->user();
       
        $lombaList = Lomba::where('kategori_lomba', $kategori)
                          ->orderBy('tanggal_pelaksanaan', 'desc')
                          ->paginate(9);

        return view('penyelenggara.lomba-by-kategori', compact('organizer', 'lombaList', 'kategori'));
    }
    public function riwayatLomba()
    {
        $organizer = Auth::guard('pengguna')->user();

        $lombaList = Lomba::where('nama_penyelenggara', $organizer->nama)
                          ->orderBy('id_lomba', 'desc')
                          ->paginate(10); 

        return view('penyelenggara.riwayat-lomba', compact('organizer', 'lombaList'));
    }
}
