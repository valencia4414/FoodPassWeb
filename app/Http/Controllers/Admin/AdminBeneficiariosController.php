<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeneficiarioSena;
use App\Models\CargaBeneficiario;
use App\Models\Canje;
use App\Services\BeneficiariosImportService;
use App\Services\SrsFoodPassService;
use Illuminate\Http\Request;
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
                $q->where('nombre_completo', 'like', "%{$busqueda}%")->orWhere('email', 'like', "%{$busqueda}%")->orWhere('numero_documento', 'like', "%{$busqueda}%");
            });
        }
        if ($filtroEstado === 'activos') $query->where('activo', 1);
        elseif ($filtroEstado === 'inactivos') $query->where('activo', 0);

        $beneficiarios = $query->orderByDesc('activo')->orderBy('nombre_completo')->paginate(20);
        $totalBeneficiarios = BeneficiarioSena::count();
        $totalActivos       = BeneficiarioSena::where('activo', 1)->count();
        $totalInactivos     = BeneficiarioSena::where('activo', 0)->count();
        $historialCargas    = CargaBeneficiario::orderByDesc('id')->take(10)->get();

        return view('admin.beneficiarios.index', compact('beneficiarios', 'totalBeneficiarios', 'totalActivos', 'totalInactivos', 'busqueda', 'filtroEstado', 'historialCargas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:150', 'email' => 'required|email|max:150',
            'numero_documento' => 'required|string|max:30', 'activo' => 'required|in:0,1',
        ]);

        $email = strtolower(trim($request->email));
        $activo = (bool) $request->activo;

        $beneficiario = BeneficiarioSena::updateOrCreate(['email' => $email], [
            'nombre_completo' => trim($request->nombre_completo), 'numero_documento' => trim($request->numero_documento),
            'activo' => $activo, 'sincronizado_at' => now(),
        ]);

        SrsFoodPassService::registrarAuditoria('ADMIN_BENEFICIARIO_REGISTRADO', 'Administración', "Aprendiz {$beneficiario->nombre_completo} registrado.", ['email' => $email]);
        return back()->with('success', "Aprendiz {$beneficiario->nombre_completo} guardado correctamente.");
    }

    public function toggleActivo($id)
    {
        $beneficiario = BeneficiarioSena::findOrFail($id);
        $beneficiario->activo = !$beneficiario->activo;
        $beneficiario->sincronizado_at = now();
        $beneficiario->save();

        SrsFoodPassService::registrarAuditoria('ADMIN_BENEFICIARIO_TOGGLE', 'Administración', "Estado de {$beneficiario->nombre_completo} cambiado a " . ($beneficiario->activo ? 'ACTIVO' : 'INACTIVO'));
        return back()->with('success', "¡{$beneficiario->nombre_completo} ha sido " . ($beneficiario->activo ? 'ACTIVADO' : 'INACTIVADO') . "!");
    }

    public function subirArchivo(Request $request, BeneficiariosImportService $importService)
    {
        $request->validate(['archivo' => 'required|file|max:10240']);
        $archivo = $request->file('archivo');
        $extension = strtolower($archivo->getClientOriginalExtension());
        
        if (!in_array($extension, ['xlsx', 'ods', 'csv', 'txt'])) return back()->with('error', "Formato no válido.");

        try {
            $res = $importService->procesar($archivo, auth()->user()->nombre ?? 'Admin');
            return back()->with('success', "Sincronización finalizada: {$res['aprendices_activados']} activados y {$res['aprendices_inactivados']} inactivados.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function descargarArchivoCarga($id)
    {
        $carga = CargaBeneficiario::findOrFail($id);
        if (!Storage::disk('local')->exists($carga->ruta_archivo_privado)) return back()->with('error', 'El archivo ya no existe.');
        return Storage::disk('local')->download($carga->ruta_archivo_privado, $carga->nombre_archivo_original);
    }

    public function destroy($id)
    {
        $beneficiario = BeneficiarioSena::findOrFail($id);
        $beneficiario->delete();
        return back()->with('success', "Beneficiario eliminado.");
    }

    public function canjes(Request $request)
    {
        $estado = $request->input('estado');
        $query = Canje::with('user')->orderByDesc('id');
        if ($estado) $query->where('estado', $estado);
        $canjes = $query->paginate(25);
        return view('admin.canjes.index', compact('canjes', 'estado'));
    }

    public function actualizarEstadoCanje(Request $request, $id)
    {
        $request->validate(['estado' => 'required|in:pendiente,exitoso,entregado,expirado,rechazado']);
        $canje = Canje::findOrFail($id);
        $canje->estado = $request->estado;
        $canje->save();
        return back()->with('success', "Canje #FP-" . str_pad($canje->id, 4, '0', STR_PAD_LEFT) . " actualizado.");
    }
}