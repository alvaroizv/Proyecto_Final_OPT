<?php

namespace App\Http\Controllers;

use App\Models\Arma;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;

class ArmaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }
    public function index(): View
    {
        $armas = Arma::all();
        return view('arma.index', ["armas" => $armas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('arma.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
    'nombre' => 'required|string|max:255|unique:arma,nombre', 
    
    'descripcion' => 'required|string|max:1000',
    
    'ataque' => 'required|integer|min:1', 
]);

        $arma = new Arma($validatedData);
        $result = false;
        $txtmessage = 'Error desconocido al crear un arma.';
        
        try {
            $result = $arma->save(); 
            $txtmessage = 'Arma forjada con éxito! Una nueva arma ha sido añadida.';
            
        } catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Error: Ya existe una arma con este nombre (Clave única duplicada).';
        } catch (QueryException $e) {
            $txtmessage = 'Error de Base de Datos: Verifique que todos los campos obligatorios estén correctos.';
        } catch (\Exception $e) {
            $txtmessage = 'Error inesperado: ' . $e->getMessage();
        }
        $message = [
            'mensajeTexto' => $txtmessage,
        ];
        
        if($result) {
            return redirect()->route('armas.index')->with($message);
        } else {
            return back()->withInput()->withErrors($message);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(arma $arma)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(arma $arma)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, arma $arma)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arma $arma)
    {
        try {
            if ($arma->image) {
            Storage::disk('public')->delete($arma->image);
        }
            $result = $arma->delete();
            $textMessage = 'El arma se ha eliminado.';
        } catch(\Exception $e) {
            $textMessage = 'El arma no se ha podido eliminar.';
            $result = false;
        }
        $message = [
            'mensajeTexto' => $textMessage,
        ];
        if($result) {
            return redirect()->route('armas.index')->with('success',$textMessage);
        } else {
            return back()->withInput()->withErrors($textMessage);
        }
    }
}