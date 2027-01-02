<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    // Mengecek apakah pengguna login dan memiliki peran yang diizinkan
    public function handle(Request $request, Closure $next, string ...$daftarPeran): Response
    {
        $pengguna = $request->user();

        if (! $pengguna) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda belum login. Silakan masuk terlebih dahulu.',
                    'data' => null,
                    'errors' => null,
                ], 401);
            }

            return redirect()->route('login');
        }

        if (! in_array($pengguna->role, $daftarPeran, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak. Akun pimpinan hanya memiliki izin lihat (read-only).',
                    'data' => null,
                    'errors' => ['role' => ['Peran ' . $pengguna->role . ' tidak diizinkan melakukan perubahan data.']],
                ], 403);
            }

            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
