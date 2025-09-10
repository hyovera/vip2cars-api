<?php

namespace App\Http\Controllers\Api;
use App\Models\Vehiculo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    public function index()
    {
        return response()->json(Vehiculo::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placa' => 'required|unique:vehiculos',
            'marca' => 'required',
            'modelo' => 'required',
            'anio_fabricacion' => 'required|digits:4',
            'nombre_cliente' => 'required',
            'apellidos_cliente' => 'required',
            'documento_cliente' => 'required',
        ]);

        $vehiculo = Vehiculo::create($validated + $request->only(['correo_cliente', 'telefono_cliente']));
        return response()->json($vehiculo, 201);
    }

    public function show(Vehiculo $vehiculo)
    {
        return response()->json($vehiculo);
    }

    public function update(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'placa' => 'required|unique:vehiculos,placa,'.$vehiculo->id,
        ]);

        $vehiculo->update($request->all());
        return response()->json($vehiculo);
    }

    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->delete();
        return response()->json(null, 204);
    }
}
