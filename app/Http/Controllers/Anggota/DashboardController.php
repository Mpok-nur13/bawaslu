<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\RegulationDocument;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get statistics for anggota's documents
        $totalDocuments = RegulationDocument::where('user_id', $user->id)->count();
        $activeDocuments = RegulationDocument::where('user_id', $user->id)->where('is_active', true)->count();
        
        return view('anggota.dashboard', compact('totalDocuments', 'activeDocuments'));
    }
}
