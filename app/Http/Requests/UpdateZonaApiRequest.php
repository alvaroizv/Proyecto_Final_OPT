<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\StoreZonaRequest; 

class UpdateZonaApiRequest extends StoreZonaRequest
{
   public function rules(): array
    {
        $rules = parent::rules();

        /* Busco el ID de la zona que voy a actualizar, a través de la URL (petición) */
        $id = $this->route('elemento')->id;

        $rules['nombre'] = 'required|string|max:255|unique:zona,nombre,' . $id;

        return $rules;

    }
}
