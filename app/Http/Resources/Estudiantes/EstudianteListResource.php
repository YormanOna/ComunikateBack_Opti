<?php

namespace App\Http\Resources\Estudiantes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EstudianteListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo' => 'estudiante',
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'cedula' => $this->cedula,
            'correo' => $this->correo,
            'celular' => $this->celular,
            'ciudad' => $this->whenLoaded('ciudad', fn() => $this->ciudad ? [
                'nombre' => $this->ciudad->nombre,
            ] : null),
            'es_activo' => $this->es_activo,
            'total_cursos' => $this->total_cursos,
            'estado_pago' => $this->estado_pago,
            'saldo_pendiente' => $this->saldo_pendiente,
        ];
    }
}
