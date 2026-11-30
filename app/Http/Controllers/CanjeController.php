<?php

namespace App\Http\Controllers;

use App\Models\Canje;
use App\Models\Restaurante;
use App\Models\BeneficiarioSena;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CanjeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isAdmin()) return redirect()->route('admin.platillos.index');

        // Buscar QR activo (vigente, no canjeado)
        $qrActivo = Canje::where('usuario_id', $user->id)
            ->vigentes()
            ->orderByDesc('creado_en')
            ->first();

        $ultimoQr = $qrActivo?->codigo_qr;
        $codigoManual = $qrActivo?->codigo_qr;

        return view('canje_foodpass.index', compact('user', 'ultimoQr', 'codigoManual'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->isAdmin()) return redirect()->route('admin.platillos.index');

        // Verificar si ya tiene un QR vigente hoy
        $qrExistente = Canje::where('usuario_id', $user->id)
            ->deHoy()
            ->vigentes()
            ->first();

        if ($qrExistente) {
            return back()->with('info', 'Ya tienes un código QR activo para hoy.');
        }

        // Generar código QR
        $codigo = 'FP-QR-' . strtoupper(Str::random(8));
        $expira = Canje::expiracionHoy();

        // Si ya pasó la hora de cierre, expirar mañana
        if ($expira->isPast()) {
            $expira = Carbon::tomorrow()->setTimeFromTimeString(Canje::HORA_CIERRE);
        }

        $restaurante = Restaurante::first();
        $beneficiario = BeneficiarioSena::where('email', $user->email)
            ->orWhere('numero_documento', $user->documento)
            ->where('activo', true)
            ->first();

        $canje = Canje::create([
            'usuario_id'          => $user->id,
            'beneficiario_sena_id' => $beneficiario?->id,
            'restaurante_id'      => $restaurante?->id,
            'monto'               => 0,
            'fecha_canje'         => now(),
            'periodo'             => now()->toDateTimeString(),
            'estado'              => 'pendiente',
            'detalle'             => 'Beneficio Almuerzo SENA',
            'codigo_qr'           => $codigo,
            'expira_en'           => $expira,
        ]);

        return back()
            ->with('success', 'Código QR generado correctamente.')
            ->with('nuevoQr', $canje->codigo_qr);
    }

    public function validar(Request $request)
    {
        $request->validate(['codigo_qr' => 'required|string']);

        $canje = Canje::where('codigo_qr', $request->codigo_qr)->first();

        if (!$canje) {
            return response()->json([
                'valido' => false,
                'mensaje' => 'Código QR no encontrado.',
            ], 404);
        }

        if (!$canje->estaVigente()) {
            return response()->json([
                'valido' => false,
                'mensaje' => 'Este código QR ha expirado.',
            ], 410);
        }

        if ($canje->fueCanjeado()) {
            return response()->json([
                'valido' => false,
                'mensaje' => 'Este código QR ya fue canjeado.',
            ], 409);
        }

        // Marcar como canjeado
        $canje->update(['estado' => 'entregado']);

        return response()->json([
            'valido' => true,
            'mensaje' => 'Canje validado correctamente.',
            'canje' => $canje,
            'beneficiario' => $canje->user,
        ]);
    }
}
