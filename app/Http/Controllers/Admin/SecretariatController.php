<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SecretariatController extends Controller
{
    public function index()
    {
        $secretariats = Profile::where('type', 'secretariat')
            ->ordered()
            ->paginate(10);

        return view('admin.secretariats.index', compact('secretariats'));
    }

    public function create()
    {
        return view('admin.secretariats.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        // Set default values
        $validated['name'] = $request->input('name', 'Sekretariat');
        $validated['type'] = 'secretariat';
        $validated['is_active'] = $request->input('is_active', 1);
        $validated['order'] = $request->input('order', 0);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('secretariats', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Profile::create($validated);

        return redirect()
            ->route('secretariats.index')
            ->with('success', 'Data Profil Sekretariat berhasil ditambahkan!');
    }

    public function edit(Profile $secretariat)
    {
        return view('admin.secretariats.edit', compact('secretariat'));
    }

    public function update(Request $request, Profile $secretariat)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        // Keep existing values or use defaults
        $validated['name'] = $request->input('name', $secretariat->name);
        $validated['is_active'] = $request->input('is_active', 1);
        $validated['order'] = $request->input('order', $secretariat->order);

        if ($request->hasFile('photo')) {
            // Delete old photo
            $secretariat->deletePhoto();
            $validated['photo'] = $request->file('photo')->store('secretariats', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $secretariat->update($validated);

        return redirect()
            ->route('secretariats.index')
            ->with('success', 'Data Profil Sekretariat berhasil diperbarui!');
    }

    public function destroy(Profile $secretariat)
    {
        $secretariat->deletePhoto();
        $secretariat->delete();

        return redirect()
            ->route('secretariats.index')
            ->with('success', 'Data Profil Sekretariat berhasil dihapus!');
    }
}
