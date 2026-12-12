<?php

namespace Modules\Lamaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class LamaranController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $lamarans = Lamaran::with(['user', 'lowongan'])
            ->when(!$user->isAdmin(), function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(10);

        return view('lamaran::index', compact('lamarans'));
    }

    public function create()
    {
        $lowongans = Lowongan::all();

        return view('lamaran::create', compact('lowongans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('cv_file')) {
            $file = $request->file('cv_file');

            $validated['cv_file'] = $file->store('cv', 'public');
            $validated['nama_cv'] = $file->getClientOriginalName();
        }

        Lamaran::create($validated);

        return redirect()
            ->route('lamaran.index')
            ->with('success', 'Lamaran berhasil ditambahkan.');
    }

    public function show(Lamaran $lamaran)
    {
        $this->authorizeLamaran($lamaran);

        $lamaran->load(['user', 'lowongan']);

        return view('lamaran::show', compact('lamaran'));
    }

    public function edit(Lamaran $lamaran)
    {
        $this->authorizeLamaran($lamaran);

        $lowongans = Lowongan::all();

        return view('lamaran::edit', compact(
            'lamaran',
            'lowongans'
        ));
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        $this->authorizeLamaran($lamaran);

        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('cv_file')) {
            if ($lamaran->cv_file) {
                Storage::disk('public')->delete($lamaran->cv_file);
            }

            $file = $request->file('cv_file');

            $validated['cv_file'] = $file->store('cv', 'public');
            $validated['nama_cv'] = $file->getClientOriginalName();
        }

        $lamaran->update($validated);

        return redirect()
            ->route('lamaran.index')
            ->with('success', 'Lamaran berhasil diperbarui.');
    }

    public function destroy(Lamaran $lamaran)
    {
        $this->authorizeLamaran($lamaran);

        if ($lamaran->cv_file) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }

        $lamaran->delete();

        return redirect()
            ->route('lamaran.index')
            ->with('success', 'Lamaran berhasil dihapus.');
    }

    private function authorizeLamaran(Lamaran $lamaran): void
    {
        $user = auth()->user();

        if (!$user->isAdmin() && $lamaran->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke lamaran ini.');
        }
    }
}
