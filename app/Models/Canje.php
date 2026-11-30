<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Canje extends Model
{
    use HasFactory;

    protected $table = 'canjes';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    public const HORA_APERTURA = '09:00';
    public const HORA_CIERRE   = '15:30';

    protected $fillable = [
        'usuario_id', 'user_id', 'beneficiario_sena_id', 'restaurante_id',
        'monto', 'fecha_canje', 'periodo', 'estado', 'detalle', 'codigo_qr', 'expira_en',
    ];

    protected $casts = [
        'fecha_canje'    => 'datetime',
        'monto'          => 'decimal:2',
        'expira_en'      => 'datetime',
        'creado_en'      => 'datetime',
        'actualizado_en' => 'datetime',
    ];

    public function getUserIdAttribute() { return $this->attributes['usuario_id'] ?? null; }
    public function setUserIdAttribute($value): void { $this->attributes['usuario_id'] = $value; }

    public function estaVigente(): bool
    {
        if (!$this->expira_en) return false;
        return Carbon::now()->lessThan($this->expira_en) && !in_array($this->estado, ['expirado', 'rechazado']);
    }

    public static function dentroDeHorario(): bool
    {
        $ahora    = Carbon::now();
        $apertura = Carbon::today()->setTimeFromTimeString(self::HORA_APERTURA);
        $cierre   = Carbon::today()->setTimeFromTimeString(self::HORA_CIERRE);
        return $ahora->greaterThanOrEqualTo($apertura) && $ahora->lessThanOrEqualTo($cierre);
    }

    public static function expiracionHoy(): Carbon
    {
        return Carbon::today()->setTimeFromTimeString(self::HORA_CIERRE);
    }

    public function fueCanjeado(): bool { return in_array($this->estado, ['exitoso', 'entregado']); }
    public function scopeVigentes($query) { return $query->where('expira_en', '>', Carbon::now())->whereNotIn('estado', ['expirado', 'rechazado']); }
    public function scopeDeHoy($query) { return $query->whereDate('fecha_canje', today()); }

    public function user() { return $this->belongsTo(User::class, 'usuario_id'); }
    public function usuario() { return $this->user(); }
    public function restaurante() { return $this->belongsTo(Restaurante::class, 'restaurante_id'); }
    public function beneficiario() { return $this->belongsTo(BeneficiarioSena::class, 'beneficiario_sena_id'); }
}