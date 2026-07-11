<?php

namespace App\Http\Resources\Finance;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PagoHistorialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo_movimiento' => $this->tipo_movimiento,
            'fecha_pago' => $this->fecha_pago?->format('Y-m-d'),
            'concepto' => $this->concepto,
            'estudiante_nombre' => $this->estudiante_nombre,
            'categoria' => $this->categoria,
            'monto' => $this->monto,
            'metodo_pago' => $this->metodo_pago,
            'comprobante_url' => $this->comprobante_url,
            'estado_verificacion' => $this->estado_verificacion,
        ];
    }
}
