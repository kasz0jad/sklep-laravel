<?php

/*
 * PLIK: app/Http/Middleware/RoleMiddleware.php
 *
 * ZAWIERA:
 *   - Kontrola ról: wpuszcza tylko zalogowanych z dozwoloną rolą, innym pokazuje błąd 403
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Które trasy są chronione i jakimi rolami: routes/web.php (role:klient, role:moderator,admin, role:admin)
 *   - Rejestracja aliasu 'role': bootstrap/app.php
 *   - Skąd bierze się rola: kolumna users.role (migracja add_role_to_users_table, model User, nadawana w AuthController::register lub w Admin/UserController)
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // $roles = role z trasy, np. role:moderator,admin -> ['moderator','admin']; odrzuca niezalogowanych i osoby bez dozwolonej roli (403)
        if (! $request->user() || ! in_array($request->user()->role, $roles)) {
            abort(403, 'Brak uprawnień.');
        }

        // rola OK - przepuszcza żądanie dalej do kontrolera
        return $next($request);
    }
}