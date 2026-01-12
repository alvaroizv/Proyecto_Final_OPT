<?php

namespace App\Http\Controllers;

use App\Models\Zona;
use App\Http\Requests\StoreZonaRequest;
use App\Http\Requests\UpdateZonaApiRequest;
use Illuminate\Http\Request;

class ApiRESTController extends Controller
{
    // GET /api/elementos
    public function index()
    {
        // Paginación de 1 zona por página
        $zonas = Zona::paginate(1);
        // Devolvemos todas las zonas con código de aceptación (200)
        return response()->json($zonas, 200);
    }

    // POST /api/elementos
    public function store(StoreZonaRequest $request)
    {
        // Una vez validada la zona, la creamos con el método create
        $nuevaZona = Zona::create($request->all());
        
        // Devolvemos la zona creada con código de creado (201)
        return response()->json([
            'message' => 'Zona creada con éxito',
            'data' => $nuevaZona 
        ], 201);
    }   

    // GET /api/elementos/{id}
    public function show(Zona $elemento)
    {
        return response()->json($elemento, 200);
    }

    // PUT /api/elementos/{id}
    public function update(UpdateZonaApiRequest $request, Zona $elemento)
    {
        // Actualizamos los datos validados
        $elemento->update($request->all());
        return response()->json($elemento, 200);
    }

    // DELETE /api/elementos/{id}
    public function destroy(Zona $elemento)
    {
        $elemento->delete();
        return response()->json(['message' => 'Elemento eliminado'], 200);
    }
}