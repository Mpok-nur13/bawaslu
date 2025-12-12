<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectAnggotaFromAdmin
{
    /**
     * Handle an incoming request.
     * 
     * Redirect anggota from admin pages to their appropriate pages
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip middleware for auth routes (login, logout, register, password reset, etc.)
        if ($request->is('login') || 
            $request->is('logout') || 
            $request->is('register') ||
            $request->is('password/*') ||
            $request->is('forgot-password') ||
            $request->is('reset-password/*') ||
            $request->is('verify-email/*') ||
            $request->is('email/verification-notification')) {
            return $next($request);
        }
        
        // Only run if user is authenticated
        if (!$request->user()) {
            return $next($request);
        }
        
        if ($request->user()->role === 'anggota') {
            // If anggota tries to access /dashboard, redirect to anggota dashboard
            if ($request->is('dashboard')) {
                return redirect()->route('anggota.dashboard');
            }
            
            // If anggota tries to access admin regulation-documents, redirect to anggota page
            if ($request->is('regulation-documents*')) {
                // Preserve menu_id if exists
                $menuId = $request->get('menu_id');
                $url = route('anggota.regulation-documents.index');
                if ($menuId) {
                    $url .= '?menu_id=' . $menuId;
                }
                return redirect($url);
            }
            
            // If anggota tries to access other admin pages, redirect to anggota dashboard
            if ($request->is('users*') || 
                $request->is('banners*') || 
                $request->is('posts*') || 
                $request->is('categories*') || 
                $request->is('pages*') || 
                $request->is('menus*') ||
                $request->is('documents*') ||
                $request->is('regulations*') ||
                $request->is('profiles*')) {
                return redirect()->route('anggota.dashboard')
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }

        return $next($request);
    }
}

