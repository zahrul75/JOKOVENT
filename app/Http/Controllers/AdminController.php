<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lomba;
use App\Models\PendaftaranLomba;
use App\Models\Pengguna; 
use App\Models\KategoriLomba;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Memastikan semua method di controller ini hanya bisa diakses oleh admin.
     */
    public function __construct()
    {
        // Middleware ini akan diterapkan ke semua method di dalam controller ini.
        // Asumsi guard untuk admin bernama 'admin'.
        $this->middleware('auth:admin');
    }

    /**
     * Menampilkan dashboard admin dengan data ringkasan.
     */
    public function dashboard()
    {
        $jumlah_lomba_pending = Lomba::where('status_lomba', 'Pending')->count();
        $jumlah_pendaftaran_pending = PendaftaranLomba::where('status_pendaftaran', 'Pending')->count();
        $total_lomba = Lomba::count();
        $total_pendaftar = PendaftaranLomba::count();
        $total_pengguna = Pengguna::count(); // Jumlah semua pengguna (peserta + penyelenggara)

        return view('admin.dashboard', compact(
            'jumlah_lomba_pending', 
            'jumlah_pendaftaran_pending',
            'total_lomba',
            'total_pendaftar',
            'total_pengguna'
        ));
    }

    // --- MANAJEMEN LOMBA ---

    /**
     * Menampilkan daftar semua lomba.
     */
    public function daftarLomba()
    {
        $lombaList = Lomba::orderBy('id_lomba', 'desc')->paginate(10); // Menampilkan 10 lomba per halaman
        return view('admin.lomba.index', compact('lombaList'));
    }

    /**
     * Memperbarui status lomba (misal: 'Diterima' atau 'Ditolak').
     */
    public function updateStatusLomba(Request $request, $id_lomba)
    {
        $request->validate(['status_lomba' => 'required|in:Diterima,Ditolak,Pending']);
        
        $lomba = Lomba::findOrFail($id_lomba);
        $lomba->status_lomba = $request->status_lomba;
        $lomba->save();

        return redirect()->route('admin.lomba.index')->with('success', 'Status lomba "' . $lomba->nama_lomba . '" berhasil diperbarui.');
    }

    /**
     * Menghapus data lomba.
     */
    public function hapusLomba($id_lomba)
    {
        $lomba = Lomba::findOrFail($id_lomba);
        $namaLomba = $lomba->nama_lomba;
        
        // Hapus gambar terkait dari storage jika ada
        if ($lomba->gambar) {
            Storage::disk('public')->delete($lomba->gambar);
        }
        
        $lomba->delete();

        return redirect()->route('admin.lomba.index')->with('success', 'Lomba "' . $namaLomba . '" berhasil dihapus.');
    }

    public function storeKategori(Request $request)
    {
        // 1. Validasi input dari form
        $validatedData = $request->validate([
            
            'kategori_lomba' => 'required|string|unique:tb_kategorilomba,kategori_lomba|max:255',
            'gambar_kategori' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:1024',
        ]);

        $pathGambar = null;
        // 2. Cek apakah ada file gambar yang di-upload
        if ($request->hasFile('gambar_kategori')) {
                        $pathGambar = $request->file('gambar_kategori')->store('kategori_gambar', 'public');
        }

        // 3. Buat record baru di database
        KategoriLomba::create([
            'kategori_lomba' => $validatedData['kategori_lomba'],
            'gambar_kategori' => $pathGambar,
        ]);

        // 4. Redirect kembali ke halaman manajemen kategori dengan pesan sukses
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori baru "' . $validatedData['kategori_lomba'] . '" berhasil ditambahkan.');
    }

    // --- MANAJEMEN PENDAFTARAN ---

    public function daftarPendaftaran()
    {
        
        $pendaftaranList = PendaftaranLomba::with('lomba')->orderBy('id_pendaftaran', 'desc')->paginate(10);
        return view('admin.pendaftaran.index', compact('pendaftaranList'));
    }

    /**
     * Memperbarui status pendaftaran (misal: 'Diterima' atau 'Ditolak').
     */
    public function updateStatusPendaftaran(Request $request, $id_pendaftaran)
    {
        $request->validate(['status_pendaftaran' => 'required|in:Diterima,Ditolak,Pending']);
        
        $pendaftaran = PendaftaranLomba::findOrFail($id_pendaftaran);
        $pendaftaran->status_pendaftaran = $request->status_pendaftaran;
        $pendaftaran->save();
        
        return redirect()->route('admin.pendaftaran.index')->with('success', 'Status pendaftaran untuk "' . $pendaftaran->nama_peserta . '" berhasil diperbarui.');
    }

    /**
     * Menghapus data pendaftaran.
     */
    public function hapusPendaftaran($id_pendaftaran)
    {
        $pendaftaran = PendaftaranLomba::findOrFail($id_pendaftaran);
        $namaPeserta = $pendaftaran->nama_peserta;

        
        if ($pendaftaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pendaftaran->bukti_pembayaran);
        }
        
        $pendaftaran->delete();

        return redirect()->route('admin.pendaftaran.index')->with('success', 'Pendaftaran atas nama "' . $namaPeserta . '" berhasil dihapus.');
    }
    public function daftarPengguna()
    {
        
        $penggunaList = Pengguna::orderBy('id_pengguna', 'desc')->paginate(15); 

        return view('admin.pengguna.index', compact('penggunaList'));
    }

    public function hapusPengguna($id_pengguna)
    {
        $pengguna = Pengguna::findOrFail($id_pengguna);
        $namaPengguna = $pengguna->nama;

        // 1. Hapus foto profil dari storage jika ada
        if ($pengguna->profile_picture) {
            Storage::disk('public')->delete($pengguna->profile_picture);
        }

        // 2. Cari semua pendaftaran yang terkait dengan pengguna ini
        $pendaftarans = PendaftaranLomba::where('id_pengguna', $id_pengguna)->get();
        foreach ($pendaftarans as $pendaftaran) {
            
            if ($pendaftaran->bukti_pembayaran) {
                Storage::disk('public')->delete($pendaftaran->bukti_pembayaran);
            }
            
            $pendaftaran->delete();
        }
        
        
        // 3. Hapus pengguna itu sendiri
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna "' . $namaPengguna . '" beserta seluruh riwayat pendaftarannya telah berhasil dihapus.');
    }

    public function daftarKategori()
    {
        $kategoriList = KategoriLomba::all();
        return view('admin.kategori.index', compact('kategoriList'));
    }

    public function updateGambarKategori(Request $request, $id_kategori)
    {
        $request->validate([
            'gambar_kategori' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:1024', // Maks 1MB
        ]);

        $kategori = KategoriLomba::findOrFail($id_kategori);

        
        if ($kategori->gambar_kategori) {
            Storage::disk('public')->delete($kategori->gambar_kategori);
        }

        
        $path = $request->file('gambar_kategori')->store('kategori_gambar', 'public');
        
        $kategori->gambar_kategori = $path;
        $kategori->save();

        return redirect()->route('admin.kategori.index')->with('success', 'Gambar untuk kategori "' . $kategori->kategori_lomba . '" berhasil diperbarui.');
    }
}