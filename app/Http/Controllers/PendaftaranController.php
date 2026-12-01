<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'nisn'         => ['required', 'digits:10'],
            'jenis_kelamin'=> ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:50'],
            'tanggal_lahir'=> ['required', 'date', 'before:today'],
            'alamat'       => ['required', 'string'],
            'asal_sekolah' => ['required', 'string', 'max:100'],
            'nama_ortu'    => ['required', 'string', 'max:100'],
            'no_hp'        => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'jurusan_id'   => ['required', 'exists:jurusans,id'],
        ];
    }

    // READ: dashboard menampilkan data pendaftaran milik user yang login
    public function index()
    {
        $p = auth()->user()->pendaftaran()->with('jurusan')->first();
        return view('pendaftaran.index', compact('p'));
    }

    public function create()
    {
        if (auth()->user()->pendaftaran) {
            return redirect()->route('dashboard');
        }
        return view('pendaftaran.form', ['p' => null, 'jurusans' => Jurusan::orderBy('nama')->get()]);
    }

    // CREATE
    public function store(Request $request)
    {
        if (auth()->user()->pendaftaran) {
            return redirect()->route('dashboard');
        }

        $p = auth()->user()->pendaftaran()->create(
            $request->validate($this->rules()) + ['status' => 'Menunggu Verifikasi']
        );

        // Nomor daftar otomatis, contoh: PPDB-2026-0007
        $p->update(['no_daftar' => sprintf('PPDB-%s-%04d', date('Y'), $p->id)]);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil disimpan.');
    }

    public function edit()
    {
        $p = auth()->user()->pendaftaran;
        abort_unless($p, 404);
        return view('pendaftaran.form', ['p' => $p, 'jurusans' => Jurusan::orderBy('nama')->get()]);
    }

    // UPDATE
    public function update(Request $request)
    {
        $p = auth()->user()->pendaftaran;
        abort_unless($p, 404);
        $p->update($request->validate($this->rules()));

        return redirect()->route('dashboard')->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    // DELETE
    public function destroy()
    {
        auth()->user()->pendaftaran?->delete();
        return redirect()->route('dashboard')->with('success', 'Data pendaftaran dihapus.');
    }

    public function cetak()
    {
        $p = auth()->user()->pendaftaran()->with('jurusan')->first();
        abort_unless($p, 404);
        return view('pendaftaran.cetak', compact('p'));
    }
}
