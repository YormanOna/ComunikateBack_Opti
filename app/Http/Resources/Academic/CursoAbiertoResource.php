<?php

namespace App\Http\Resources\Academic;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CursoAbiertoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre_instancia' => $this->nombre_instancia,
            'semestre' => $this->semestre,
            'modalidad' => $this->modalidad,
            'fecha_inicio' => $this->fecha_inicio?->format('Y-m-d'),
            'fecha_fin' => $this->fecha_fin?->format('Y-m-d'),
            'precio_base' => $this->precio_base,
            'capacidad' => $this->capacidad,
            'es_activo' => $this->es_activo,
            'created_at' => $this->created_at,
            'catalogo' => $this->whenLoaded('catalogo', fn() => $this->catalogo ? [
                'id' => $this->catalogo->id,
                'nombre' => $this->catalogo->nombre,
                'categoria' => $this->catalogo->categoria,
            ] : null),
            'docente' => $this->whenLoaded('docente', fn() => $this->docente ? [
                'id' => $this->docente->id,
                'nombres' => $this->docente->nombres,
                'apellidos' => $this->docente->apellidos,
            ] : null),
            'ciudad' => $this->whenLoaded('ciudad', fn() => $this->ciudad ? [
                'id' => $this->ciudad->id,
                'nombre' => $this->ciudad->nombre,
            ] : null),
            'estudiantes_inscritos' => $this->when(
                $this->resource->relationLoaded('matriculas') || $this->resource->relationLoaded('estudiantes_inscritos'),
                fn() => $this->matriculas_count ?? $this->estudiantes_inscritos_count ?? null
            ),
            'modulos_count' => $this->whenCounted('modulos'),
            'horario' => $this->whenLoaded('horario', fn() => $this->horario ? [
                'id' => $this->horario->id,
                'nombre' => $this->horario->nombre,
            ] : null),
        ];
    }
}
