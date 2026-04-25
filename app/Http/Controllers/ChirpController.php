<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ChirpController extends Controller
{
    use AuthorizesRequests;
    /**
     * Menampilkan daftar semua chirp.
     */
    public function index()
    {
        $chirps = Chirp::with('user')
            ->latest()
            ->take(50)
            ->get();

        return view('home', [
            'chirps' => $chirps
        ]);
    }

    /**
     * Menyimpan chirp baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => 'Please write something to chirp!',
            'message.max' => 'Chirps must be 255 characters or less.',
        ]);

        // Menggunakan relasi user agar user_id otomatis terisi
        $request->user()->chirps()->create($validated);

        return redirect('/')
            ->with('success', 'Your chirp has been posted!');
    }

    /**
     * Menampilkan form edit chirp.
     */
    public function edit(Chirp $chirp)
    {
        // Memastikan hanya pemilik yang bisa melihat halaman edit
        $this->authorize('update', $chirp);

        return view('chirps.edit', compact('chirp'));
    }

    /**
     * Memperbarui chirp di database.
     */
    public function update(Request $request, Chirp $chirp)
    {
        // Proteksi keamanan
        $this->authorize('update', $chirp);

        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        $chirp->update($validated);

        return redirect('/')
            ->with('success', 'Chirp updated!');
    }

    /**
     * Menghapus chirp dari database.
     */
    public function destroy(Chirp $chirp)
    {
        // Proteksi keamanan
        $this->authorize('delete', $chirp);

        $chirp->delete();

        return redirect('/')
            ->with('success', 'Chirp deleted!');
    }
}