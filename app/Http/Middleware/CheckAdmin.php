<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем, авторизован ли пользователь
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        // Проверяем, является ли пользователь администратором
        $user = Auth::user();
        
        // Проверяем разными способами (на случай проблем с Spatie)
        $isAdmin = false;
        
        // Способ 1: Через Spatie (если работает)
        if (method_exists($user, 'hasRole')) {
            $isAdmin = $user->hasRole('administrator');
        }
        
        // Способ 2: Через прямое поле в БД (если есть поле role)
        if (!$isAdmin && isset($user->role)) {
            $isAdmin = $user->role === 'administrator';
        }
        
        // Способ 3: Через email (админ по умолчанию)
        if (!$isAdmin && $user->email === 'admin@example.com') {
            $isAdmin = true;
        }
        
        if (!$isAdmin) {
            abort(403, 'Доступ запрещен. Требуются права администратора.');
        }
        
        return $next($request);
    }
}