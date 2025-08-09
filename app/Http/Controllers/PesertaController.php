<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lomba;
use App\Models\Pengguna;
use App\Models\KategoriLomba;
use App\Models\PendaftaranLomba;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesertaController extends Controller
{
    public function index()
    {
        $pengguna = Auth::guard('pengguna')->user();
        $lombaTersedia = Lomba::where('status_lomba', 'Diterima')->get();
        $kategoriLomba = KategoriLomba::all();

        return view('peserta.dashboard', compact('pengguna', 'lombaTersedia', 'kategoriLomba'));
    }

    public function caraIkut()
    {
        $pengguna = Auth::guard('pengguna')->user(); // Tambahkan ini
        return view('peserta.cara-ikut', compact('pengguna')); // Teruskan variabel
    }

    public function tentangKami()
    {
        $pengguna = Auth::guard('pengguna')->user(); // Tambahkan ini
        return view('peserta.tentang-kami', compact('pengguna')); // Teruskan variabel
    }

    // Method baru untuk menampilkan halaman "Kontak"
    public function kontak()
    {
        $pengguna = Auth::guard('pengguna')->user(); // Tambahkan ini
        return view('peserta.kontak', compact('pengguna')); // Teruskan variabel
    }


    // ... di PesertaController.php

public function showProfileForm()
{
    $pengguna = Auth::guard('pengguna')->user();
    return view('peserta.profile', compact('pengguna'));
}

public function riwayatPendaftaran()
    {
        $pengguna = Auth::guard('pengguna')->user();


        $riwayat = PendaftaranLomba::where('id_pengguna', $pengguna->id_pengguna)
                                 ->orderBy('tanggal_pelaksanaan', 'desc') 
                                 ->get();


        return view('peserta.riwayat-pendaftaran', compact('pengguna', 'riwayat'));
    }

    public function showPendaftaranLombaForm($id_lomba)
    {
        $lomba = Lomba::findOrFail($id_lomba); // Ambil data lomba atau error jika tidak ditemukan
        $pengguna = Auth::guard('pengguna')->user(); // Ambil data pengguna yang login

        // Cek apakah lomba masih bisa didaftar (misal, status lomba 'Diterima')
        if ($lomba->status_lomba !== 'Diterima') {
            return redirect()->route('pengguna.dashboard')->with('error', 'Lomba ini tidak tersedia untuk pendaftaran.');
        }
        
        // Cek apakah pengguna sudah pernah mendaftar lomba ini
        $existingRegistration = PendaftaranLomba::where('id_lomba', $id_lomba)
                                                ->where('id_pengguna', $pengguna->id_pengguna)
                                                ->first();
        if ($existingRegistration) {
            return redirect()->route('pengguna.dashboard') 
                       ->with('popup_info', 'Anda sudah terdaftar pada lomba "' . $lomba->nama_lomba . '". Cek riwayat pendaftaran Anda untuk detail.');
        }


        return view('peserta.pendaftaranlomba', compact('lomba', 'pengguna'));
    }

    /**
     * Menyimpan data pendaftaran lomba.
     */
    public function submitPendaftaranLomba(Request $request, $id_lomba)
    {
        $lomba = Lomba::findOrFail($id_lomba);
        $pengguna = Auth::guard('pengguna')->user();

        // Validasi input
        $request->validate([
            'nama_peserta' => 'required|string|max:255',
            'email_peserta' => 'required|email|max:255',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
        ],[
            'nama_peserta.required' => 'Nama peserta wajib diisi.',
            'email_peserta.required' => 'Email peserta wajib diisi.',
            'email_peserta.email' => 'Format email tidak valid.',
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format gambar yang diterima: jpeg, png, jpg, gif.',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 2MB.',
        ]);
        
        // Cek lagi apakah pengguna sudah pernah mendaftar lomba ini (untuk mencegah double submission)
        $existingRegistration = PendaftaranLomba::where('id_lomba', $id_lomba)
                                                ->where('id_pengguna', $pengguna->id_pengguna)
                                                ->first();
        if ($existingRegistration) {
            return redirect()->route('pengguna.riwayat_pendaftaran')->with('info', 'Anda sudah terdaftar pada lomba ini.');
        }

        // Handle upload file bukti pembayaran
        $pathBuktiPembayaran = null;
        if ($request->hasFile('bukti_pembayaran')) {
            // Membuat nama file unik: timestamp_namalomba_namapeserta.extension
            $originalName = pathinfo($request->file('bukti_pembayaran')->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $request->file('bukti_pembayaran')->getClientOriginalExtension();
            $safeLombaName = Str::slug($lomba->nama_lomba);
            $safePesertaName = Str::slug($request->nama_peserta);
            $fileName = time() . '_' . $safeLombaName . '_' . $safePesertaName . '.' . $extension;
            
            $pathBuktiPembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
            // Simpan path relatif tanpa 'public/' jika Anda menggunakan accessor di model atau helper asset()
            $pathBuktiPembayaran = str_replace('public/storage/', '', $pathBuktiPembayaran);
        }

        // Simpan data pendaftaran ke tb_pendaftaranlomba
        PendaftaranLomba::create([
            'id_lomba' => $lomba->id_lomba,
            'id_pengguna' => $pengguna->id_pengguna,
            'nama_penyelenggara' => $lomba->nama_penyelenggara,
            'email_penyelenggara' => $lomba->email_penyelenggara,
            'nama_lomba' => $lomba->nama_lomba,
            'kategori_lomba' => $lomba->kategori_lomba,
            'tanggal_pelaksanaan' => $lomba->tanggal_pelaksanaan,
            'jam_pelaksanaan' => $lomba->jam_pelaksanaan,
            'no_rekening' => $lomba->no_rekening,
            'biaya_lomba' => $lomba->biaya_lomba,
            // 'status_lomba' akan menggunakan default 'Pending' dari database atau bisa diatur di sini
            'nama_peserta' => $request->nama_peserta,
            'email_peserta' => $request->email_peserta,
            'bukti_pembayaran' => $pathBuktiPembayaran, // Path file yang disimpan
            'status_pendaftaran' => 'Pending', // Status awal pendaftaran
        ]);

        return redirect()->route('pengguna.riwayat_pendaftaran')->with('success', 'Pendaftaran lomba berhasil! Mohon tunggu konfirmasi dari penyelenggara.');
    }


public function updateProfile(Request $request)
{
    $pengguna = Auth::guard('pengguna')->user();

    $request->validate([
        'nama' => 'required|string|max:100',
        'email' => 'required|email|unique:tb_pengguna,email,' . $pengguna->id_pengguna . ',id_pengguna',
        'no_telpon' => 'required|string|max:15',
        'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar
    ]);

    // Tangani upload gambar profil
    if ($request->hasFile('profile_picture')) {
        // Hapus gambar lama jika ada
        if ($pengguna->profile_picture) {
            Storage::disk('public')->delete($pengguna->profile_picture);
        }
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $pengguna->profile_picture = $path;
    }

    $pengguna->nama = $request->nama;
    $pengguna->email = $request->email;
    $pengguna->no_telpon = $request->no_telpon;
    $pengguna->save();

    return redirect()->route('pengguna.profile')->with('success', 'Profil berhasil diperbarui!');
}
public function showLombaByKategori(string $kategori)
    {
        $pengguna = Auth::guard('pengguna')->user();
        
        // Ambil semua lomba yang statusnya 'Diterima' dan cocok dengan kategori yang dipilih
        $lombaList = Lomba::where('kategori_lomba', $kategori)
                          ->where('status_lomba', 'Diterima')
                          ->orderBy('tanggal_pelaksanaan', 'desc')
                          ->paginate(9); // Tampilkan 9 lomba per halaman

        // Kirim nama kategori dan daftar lomba ke view
        return view('peserta.lomba-by-kategori', compact('pengguna', 'lombaList', 'kategori'));
    }

}