<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'titulo_tarea' => $this->title,
            'esta_terminada' => $this->completed ? 'Sí' : 'No',
            'fecha_creacion' => $this->created_at->format('d/m/Y H:i'),
        ];
    }
}
