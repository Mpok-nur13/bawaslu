<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'profile');
        $profiles = Profile::where('type', $type)
            ->ordered()
            ->paginate(10);

        return view('admin.profiles.index', compact('profiles', 'type'));
    }

    public function create(Request $request)
    {
        $type = $request->get('type', 'profile');
        return view('admin.profiles.create', compact('type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:profile,structure',
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'description' => 'nullable|string',
            'education' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('profiles', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Profile::create($validated);

        return redirect()
            ->route('profiles.index', ['type' => $validated['type']])
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Profile $profile)
    {
        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $validated = $request->validate([
            'type' => 'required|in:profile,structure',
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'description' => 'nullable|string',
            'education' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            $profile->deletePhoto();
            $validated['photo'] = $request->file('photo')->store('profiles', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $profile->update($validated);

        return redirect()
            ->route('profiles.index', ['type' => $validated['type']])
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Profile $profile)
    {
        $type = $profile->type;
        $profile->deletePhoto();
        $profile->delete();

        return redirect()
            ->route('profiles.index', ['type' => $type])
            ->with('success', 'Data berhasil dihapus!');
    }
}
