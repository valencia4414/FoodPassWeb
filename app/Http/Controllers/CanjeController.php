<?php

namespace App\Http\Controllers;

use App\Models\BeneficiarioSena;
use App\Models\Canje;
use App\Models\Restaurante;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CanjeController extends Controller
{
    /**
     * Vista de canje. Solo se puede generar entre 9:00 AM y 3:30 PM.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.platillos.index');
        }

        $beneficiario = BeneficiarioSena::where('email', $user->email)
            ->where('activo', true)
            ->first();

        $esBeneficiario = (bool) $beneficiario;

        $canjesHoy = Canje::where('usuario_id', $user->id)
            ->whereDate('fecha_canje', today())
            ->orderByDesc('id')
            ->get();

        $ultimoQr = session('nuevoQr')
            ?? $canjesHoy->firstWhere('estado', 'pendiente')?->codigo_qr
            ?? $canjesHoy->first()?->codigo_qr;

        $expiraEn      = Canje::expiracionHoy();
        $dentroHorario = Canje::dentroDeHorario();
        $horaApertura  = Canje::HORA_APERTURA;
        $horaCierre    = Canje::HORA_CIERRE;

        return view('canje_foodpass.index', compact(
            'user',
            'esBeneficiario',
            'canjesHoy',
            'expiraEn',
            'ultimoQr',
            'dentroHorario',
            'horaApertura',
            'horaCierre'
        ));
    }

    /**
     * Genera nuevo QR. Bloqueado fuera de 9:00–15:30.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.platillos.index');
        }

        $beneficiario = BeneficiarioSena::where('email', $user->email)
            ->where('activo', true)
            ->first();

        if (!$beneficiario) {
            return back()->with('error', 'No eres beneficiario del programa alimentario SENA.');
        }

        if (!Canje::dentroDeHorario()) {
            return back()->with(
                'error',
                'El canje solo puede generarse entre las ' . Canje::HORA_APERTURA . ' y las ' . Canje::HORA_CIERRE . ' del día.'
            );
        }

        $restauranteId = $request->restaurante_id
            ?? Restaurante::value('id')
            ?? 1;

        $tokenUnico = strtoupper(Str::random(10));
        $codigoQr   = "FP-QR-{$user->id}-" . now()->format('YmdHis') . "-{$tokenUnico}";
        $expiraEn   = Canje::expiracionHoy();

        Canje::create([
            'usuario_id'           => $user->id,
            'beneficiario_sena_id' => $beneficiario->id,
            'restaurante_id'       => $restauranteId,
            'monto'                => $request->monto ?? 0,
            'fecha_canje'          => today(),
            'periodo'              => now()->format('Y-m-d H:i:s'),
            'estado'               => 'pendiente',
            'detalle'              => 'Beneficio Almuerzo SENA',
            'codigo_qr'            => $codigoQr,
            'expira_en'            => $expiraEn,
        ]);

        return back()
            ->with('success', '¡Nuevo código QR generado! Válido hasta las ' . Canje::HORA_CIERRE . ' de hoy.')
            ->with('nuevoQr', $codigoQr);
    }

    /**
     * Validación en punto de venta (cajero).
     */
    public function validar(Request $request)
    {
        $request->validate(['codigo_qr' => 'required|string']);

        $canje = Canje::where('codigo_qr', $request->codigo_qr)->first();

        if (!$canje) {
            return response()->json([
                'valido'  => false,
                'mensaje' => 'Código QR no encontrado en el sistema.',
            ], 404);
        }

        if (!Canje::dentroDeHorario()) {
            return response()->json([
                'valido'  => false,
                'mensaje' => 'Fuera de horario. Los canjes solo se redimen entre las ' . Canje::HORA_APERTURA . ' y las ' . Canje::HORA_CIERRE . '.',
            ], 403);
        }

        if (Carbon::now()->greaterThan($canje->expira_en) || !Carbon::parse($canje->fecha_canje)->isToday()) {
            if ($canje->estado !== 'expirado') {
                $canje->update(['estado' => 'expirado']);
            }
            return response()->json([
                'valido'   => false,
                'mensaje'  => 'El código QR ha expirado. Todos los códigos expiran a las ' . Canje::HORA_CIERRE . '.',
                'estado'   => 'expirado',
                'expirado' => true,
            ], 410);
        }

        if (in_array($canje->estado, ['exitoso', 'entregado'])) {
            return response()->json([
                'valido'  => false,
                'mensaje' => 'Este código QR ya fue redimido previamente.',
                'estado'  => $canje->estado,
            ], 409);
        }

        $canje->update(['estado' => 'exitoso']);

        return response()->json([
            'valido'       => true,
            'mensaje'      => '¡Beneficio validado y canjeado exitosamente!',
            'canje'        => $canje->load('user:id,nombre,email', 'restaurante:id,nombre'),
            'hora_canje'   => now()->format('h:i:s A'),
            'beneficiario' => $canje->user?->nombre,
        ]);
    }
}
