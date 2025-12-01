<?php

namespace App\Http\Controllers;

use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class RegulationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Regulation::with('user')->latest();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $regulations = $query->paginate(15);

        return view('admin.regulations.index', compact('regulations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.regulations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'number' => 'nullable|string|max:255',
            'type' => 'required|in:undang-undang,pkpu,perbawaslu,kpt,putusan-mk,peraturan-lain',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf|max:10240', // Max 10MB
            'issued_date' => 'nullable|date',
            'issued_by' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('regulations', $fileName, 'public');

            $validated['file_path'] = $filePath;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        $validated['user_id'] = Auth::id();
        $validated['is_active'] = $request->has('is_active');

        Regulation::create($validated);

        return redirect()->route('regulations.index')
            ->with('success', 'Regulasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Regulation $regulation)
    {
        return view('admin.regulations.show', compact('regulation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Regulation $regulation)
    {
        return view('admin.regulations.edit', compact('regulation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Regulation $regulation)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'number' => 'nullable|string|max:255',
            'type' => 'required|in:undang-undang,pkpu,perbawaslu,kpt,putusan-mk,peraturan-lain',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'issued_date' => 'nullable|date',
            'issued_by' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        // Handle file upload if new file provided
        if ($request->hasFile('file')) {
            // Delete old file
            if ($regulation->file_path) {
                Storage::disk('public')->delete($regulation->file_path);
            }

            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('regulations', $fileName, 'public');

            $validated['file_path'] = $filePath;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        $validated['is_active'] = $request->has('is_active');

        $regulation->update($validated);

        return redirect()->route('regulations.index')
            ->with('success', 'Regulasi berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Regulation $regulation)
    {
        // Delete file
        if ($regulation->file_path) {
            Storage::disk('public')->delete($regulation->file_path);
        }

        $regulation->delete();

        return redirect()->route('regulations.index')
            ->with('success', 'Regulasi berhasil dihapus.');
    }

    /**
     * Download regulation file
     */
    public function download(Regulation $regulation)
    {
        if (!$regulation->file_path || !Storage::disk('public')->exists($regulation->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Increment download count
        $regulation->incrementDownload();

        return Storage::disk('public')->download(
            $regulation->file_path,
            $regulation->file_name
        );
    }

    /**
     * Toggle active status
     */
    public function toggleStatus(Regulation $regulation)
    {
        $regulation->update(['is_active' => !$regulation->is_active]);

        return redirect()->back()
            ->with('success', 'Status regulasi berhasil diubah.');
    }
}
