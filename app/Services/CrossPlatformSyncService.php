<?php

namespace App\Services;

use App\Models\BeneficiarioSena;
use App\Models\Canje;
use App\Models\Pedido;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Sincroniza los cambios hechos por un administrador desde Web o Móvil
 * para que el usuario final los vea en ambas plataformas.
 *
 * La base de datos es el punto único de verdad; este servicio además:
 *  - crea notificaciones para el usuario afectado,
 *  - sincroniza el rol de beneficiario,
 *  - sincroniza el estado de los tokens QR.
 */
class CrossPlatformSyncService
{
    public function notificar(
        int $usuarioId,
        string $tipo,
        string $titulo,
        string $mensaje
    ): bool {
        try {
            DB::table('notificaciones')->insert([
                'usuario_id' => $usuarioId,
                'tipo'       => $tipo,
                'titulo'     => $titulo,
                'mensaje'    => $mensaje,
                'leida'      => 0,
                'created_at' => now(),
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::warning('No se pudo registrar la notificación de sincronización.', [
                'usuario_id' => $usuarioId,
                'tipo'       => $tipo,
                'error'      => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Activa o inactiva el rol de beneficiario del usuario asociado al padrón.
     * Devuelve información útil para las respuestas de la API y la auditoría.
     */
    public function sincronizarBeneficiario(BeneficiarioSena $beneficiario, string $origen = 'Web'): array
    {
        $usuario = User::query()
            ->where('email', $beneficiario->email)
            ->when($beneficiario->numero_documento, function ($query) use ($beneficiario) {
                $query->orWhere('documento', $beneficiario->numero_documento);
            })
            ->first();

        if (!$usuario) {
            return [
                'usuario_id'  => null,
                'rol'         => null,
                'notificado'  => false,
                'mensaje'     => 'El beneficiario no tiene una cuenta de usuario asociada.',
            ];
        }

        $rolBeneficiario = Role::where('nombre', 'beneficiario')->first();

        if ($rolBeneficiario) {
            if ($beneficiario->activo) {
                $usuario->roles()->syncWithoutDetaching([$rolBeneficiario->id]);
            } else {
                $usuario->roles()->detach($rolBeneficiario->id);
            }
        }

        $estado = $beneficiario->activo ? 'activado' : 'inactivado';
        $notificado = $this->notificar(
            $usuario->id,
            'beneficiario',
            'Beneficio SENA actualizado',
            "Tu beneficio SENA fue {$estado} desde {$origen}. El cambio ya está visible en la Web y en la App Móvil."
        );

        return [
            'usuario_id' => $usuario->id,
            'rol'        => $rolBeneficiario?->nombre,
            'notificado' => $notificado,
            'mensaje'    => "Usuario {$usuario->email} sincronizado como beneficiario {$estado}.",
        ];
    }

    /**
     * Notifica al usuario cuando el administrador cambia el estado del pedido.
     */
    public function notificarEstadoPedido(
        Pedido $pedido,
        string $estadoAnterior,
        string $estadoNuevo,
        string $origen = 'Web'
    ): bool {
        $anterior = $this->etiquetaEstado($estadoAnterior);
        $nuevo = $this->etiquetaEstado($estadoNuevo);

        return $this->notificar(
            $pedido->usuario_id,
            'pedido',
            "Pedido #FP-{$pedido->id} actualizado",
            "Tu pedido cambió de {$anterior} a {$nuevo}. Actualizado desde {$origen}; el cambio ya se refleja en la Web y en la App Móvil."
        );
    }

    /**
     * Marca el token QR como usado y notifica al beneficiario.
     */
    public function sincronizarQrValidado(Canje $canje, string $origen = 'Web'): void
    {
        try {
            DB::table('qr_tokens')
                ->where('token', $canje->codigo_qr)
                ->orWhere('code', $canje->codigo_qr)
                ->update(['usado' => 1]);
        } catch (\Throwable $e) {
            Log::warning('No se pudo sincronizar el token QR móvil.', [
                'canje_id' => $canje->id,
                'error'    => $e->getMessage(),
            ]);
        }

        $this->notificar(
            $canje->usuario_id,
            'canje',
            'Beneficio canjeado',
            "Tu código QR {$canje->codigo_qr} fue validado correctamente desde {$origen}."
        );
    }

    public function etiquetaEstado(string $estado): string
    {
        return match ($estado) {
            'pendiente'                     => 'Recibido / Pendiente',
            'preparacion', 'en_preparacion' => 'En preparación',
            'listo'                         => 'Listo para entrega',
            'entregado', 'exitoso'          => 'Entregado',
            'cancelado', 'rechazado'        => 'Cancelado',
            default                         => ucfirst($estado),
        };
    }
}
