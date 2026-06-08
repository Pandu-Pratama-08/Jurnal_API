<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'nis' => $this->nis,
            'rombel' => $this->rombel,
            'rayon' => $this->rayon,
            'portfolio' => $this->portfolio,
            'certificate' => $this->certificate,
            'image' => $this->image
                ? asset('storage/' . trim($this->image)) 
                : null,
        ];
    }
}
