<?php

namespace App\Http\Controllers;

use App\Models\RegistroAuditoria;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'usuario_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $registros = RegistroAuditoria::with('usuario')
            ->when(
                $filtros['desde'] ?? null,
                fn ($query, $desde) => $query->whereDate('created_at', '>=', $desde)
            )
            ->when(
                $filtros['hasta'] ?? null,
                fn ($query, $hasta) => $query->whereDate('created_at', '<=', $hasta)
            )
            ->when(
                $filtros['usuario_id'] ?? null,
                fn ($query, $usuarioId) => $query->where('usuario_id', $usuarioId)
            )
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('auditoria.index', compact('registros', 'filtros'));
    }
}
