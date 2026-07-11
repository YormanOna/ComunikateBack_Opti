<?php

namespace App\Http\Resources\Academic;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TallerListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'modalidad' => $this->modalidad,
            'estado' => $this->estado,
            'fecha_inicio' => $this->fecha_inicio?->format('Y-m-d'),
            'cupo_total' => $this->cupo_total,
            'costo' => $this->costo,
            'profesor' => $this->whenLoaded('profesor', fn() => $this->profesor ? [
                'id' => $this->profesor->id,
                'nombres' => $this->profesor->nombres,
                'apellidos' => $this->profesor->apellidos,
            ] : null),
        ];
    }
}
