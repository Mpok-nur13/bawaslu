<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;

class SmartMenuLink extends Component
{
    public $url;
    public $title;
    public $cssClass;

    public function __construct($url, $title, $cssClass = '')
    {
        // Convert admin URL to anggota URL if user is anggota
        if (Auth::check() && Auth::user()->role === 'anggota') {
            // Convert /regulation-documents to /anggota/regulation-documents
            if (str_starts_with($url, '/regulation-documents')) {
                $url = '/anggota' . $url;
            }
            // Convert /documents to /anggota/documents
            if (str_starts_with($url, '/documents')) {
                $url = '/anggota' . $url;
            }
        }
        
        $this->url = $url;
        $this->title = $title;
        $this->cssClass = $cssClass;
    }

    public function render()
    {
        return view('components.smart-menu-link');
    }
}
