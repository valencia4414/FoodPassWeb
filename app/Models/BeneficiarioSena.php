<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeneficiarioSena extends Model
{
    use HasFactory;

    protected $table = 'beneficiarios_sena';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'numero_documento',
        'nombre_completo',
        'email',
        'activo',
        'sincronizado_at',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'sincronizado_at' => 'datetime',
        'creado_en' => 'datetime',
        'actualizado_en' => 'datetime',
    ];

    /**
     * Accesor: obtiene la ficha del usuario vinculado por email.
     * Permite que $beneficiario->ficha funcione en el panel admin
     * aunque la columna no exista en esta tabla.
     */
    public function getFichaAttribute(): ?string
    {
        return User::where('email', $this->email)->value('ficha');
    }

    /**
     * Accesor: el padrón no maneja programa.
     */
    public function getProgramaAttribute(): ?string
    {
        return null;
    }
}
