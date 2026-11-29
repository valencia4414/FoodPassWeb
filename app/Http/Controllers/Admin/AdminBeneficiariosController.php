<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeneficiarioSena;
use App\Models\CargaBeneficiario;
use App\Models\Canje;
use App\Models\User;
use App\Services\BeneficiariosImportService;
use App\Services\SrsFoodPassService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminBeneficiariosController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('buscar');
        $filtroEstado = $request->input('estado');

        $query = BeneficiarioSena::query();

        if ($busqueda) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre_completo', 'like', "%{$busqueda}%")
                  ->orWhere('email', 'like', "%{$busqueda}%")
                  ->orWhere('numero_documento', 'like', "%{$busqueda}%");
            });
        }

        if ($filtroEstado === 'activos') {
            $query->where('activo', 1);
        } elseif ($filtroEstado === 'inactivos') {
            $query->where('activo', 0);
        }

        $beneficiarios = $query->orderByDesc('activo')
                               ->orderBy('nombre_completo')
                               ->paginate(20);

        $totalBeneficiarios = BeneficiarioSena::count();
        $totalActivos       = BeneficiarioSena::where('activo', 1)->count();
        $totalInactivos     = BeneficiarioSena::where('activo', 0)->count();

        $historialCargas = CargaBeneficiario::orderByDesc('id')->take(10)->get();

        return view('admin.beneficiarios.index', compact(
            'beneficiarios',
            'totalBeneficiarios',
            'totalActivos',
            'totalInactivos',
            'busqueda',
            'filtroEstado',
            'historialCargas'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_completo'  => 'required|string|max:150',
            'email'            => 'required|email|max:150',
            'numero_documento' => 'required|string|max:30',
            'activo'           => 'required|in:0,1',
        ]);

        $email  = strtolower(trim($request->email));
        $activo = (bool) $request->activo;

        $beneficiario = BeneficiarioSena::updateOrCreate(
            ['email' => $email],
            [
                'nombre_completo'  => trim($request->nombre_completo),
                'numero_documento' => trim($request->numero_documento),
                'activo'           => $activo,
                'sincronizado_at'  => now(),
            ]
        );

        SrsFoodPassService::registrarAuditoria(
            'ADMIN_BENEFICIARIO_REGISTRADO',
            'Administración',
            "Aprendiz {$beneficiario->nombre_completo} registrado en la lista de beneficiarios como " . ($activo ? 'ACTIVO' : 'INACTIVO') . " por el Administrador.",
            ['email' => $email, 'activo' => $activo]
        );

        return back()->with('success', "Aprendiz {$beneficiario->nombre_completo} guardado correctamente (" . ($activo ? 'Activo con acceso a QR' : 'Inactivo sin acceso a QR') . ').');
    }

    public function toggleActivo($id)
    {
        $beneficiario = BeneficiarioSena::findOrFail($id);
        $nuevoEstado  = !$beneficiario->activo;

        $beneficiario->activo = $nuevoEstado;
        $beneficiario->sincronizado_at = now();
        $beneficiario->save();

        SrsFoodPassService::registrarAuditoria(
            'ADMIN_BENEFICIARIO_TOGGLE',
            'Administración',
            "Estado de beneficiario para {$beneficiario->nombre_completo} ({$beneficiario->email}) cambiado a " . ($nuevoEstado ? 'ACTIVO' : 'INACTIVO') . ".",
            ['id' => $id, 'activo' => $nuevoEstado]
        );

        $msg = $nuevoEstado
            ? "¡{$beneficiario->nombre_completo} ha sido ACTIVADO en el padrón!"
            : "{$beneficiario->nombre_completo} ha sido INACTIVADO en el padrón.";

        return back()->with('success', $msg);
    }

    public function subirArchivo(Request $request, BeneficiariosImportService $importService)
    {
        $request->validate([
            'archivo' => 'required|file|max:10240',
        ], [
            'archivo.required' => 'Seleccione un archivo en formato Excel (.xlsx), OpenDocument (.ods) o CSV.',
            'archivo.max'      => 'El archivo no debe exceder los 10 megabytes.',
        ]);

        $archivo   = $request->file('archivo');
        $extension = strtolower($archivo->getClientOriginalExtension());
        $formatosValidos = ['xlsx', 'ods', 'csv', 'txt'];

        if (!in_array($extension, $formatosValidos)) {
            return back()->with('error', "El formato .{$extension} no es válido. Solo se admiten archivos .xlsx, .ods y .csv.");
        }

        try {
            $usuarioEjecutor = auth()->user() ? auth()->user()->nombre . " (" . auth()->user()->email . ")" : 'Administrador';
            $res = $importService->procesar($archivo, $usuarioEjecutor);

            $mensaje = "Sincronización finalizada: {$res['aprendices_activados']} aprendices activados y {$res['aprendices_inactivados']} inactivados.";
            if ($res['errores_count'] > 0) {
                $mensaje .= " Se omitieron {$res['errores_count']} fila(s) con inconsistencias.";
            }

            return back()->with('success', $mensaje);
        } catch (\Throwable $e) {
            return back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
    }

    public function descargarArchivoCarga($id)
    {
        $carga = CargaBeneficiario::findOrFail($id);
        if (!Storage::disk('local')->exists($carga->ruta_archivo_privado)) {
            return back()->with('error', 'El archivo privado ya no se encuentra disponible.');
        }
        return Storage::disk('local')->download($carga->ruta_archivo_privado, $carga->nombre_archivo_original);
    }

    public function destroy($id)
    {
        $beneficiario = BeneficiarioSena::findOrFail($id);
        $email  = $beneficiario->email;
        $nombre = $beneficiario->nombre_completo;

        $beneficiario->delete();

        SrsFoodPassService::registrarAuditoria(
            'ADMIN_BENEFICIARIO_ELIMINADO',
            'Administración',
            "Aprendiz {$nombre} ({$email}) eliminado de la lista de beneficiarios.",
            ['email' => $email]
        );

        return back()->with('success', "{$nombre} eliminado de la lista de beneficiarios.");
    }

    /**
     * Gestión de Canjes de la Cafetería para Administradores.
     */
    public function canjes(Request $request)
    {
        $estado = $request->input('estado');

        $query = Canje::with('user')->orderByDesc('id');

        if ($estado) {
            $query->where('estado', $estado);
        }

        $canjes = $query->paginate(25);

        return view('admin.canjes.index', compact('canjes', 'estado'));
    }

    /**
     * Actualizar estado de un canje.
     */
    public function actualizarEstadoCanje(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,exitoso,entregado,expirado,rechazado',
        ]);

        $canje = Canje::findOrFail($id);
        $canje->estado = $request->estado;
        $canje->save();

        return back()->with(
            'success',
            'Canje #FP-' . str_pad($canje->id, 4, '0', STR_PAD_LEFT)
            . " actualizado a estado '" . ucfirst($canje->estado) . "'."
        );
    }
}
