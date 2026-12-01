<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $vehiculo = Vehiculo::create([
            'placa'        => $request->input('placa', 'ENC-' . rand(100, 999)),
            'tipo_vehiculo' => $request->input('tipo_vehiculo', 'trailer'),
            'estado'    => $request->input('estado', 'habilitado'),
            'cupo_diario'        => $request->input('cupo_diario', 10,2),
            'litros_cargados'           => $request->input('litros_cargados', 9,0),
            'saldo_disponible'     => $request->input('saldo_disponible', 1),
            'ultimo_despacho'      => $request->input('ultimo_despacho', '2023-05-02'),
        ]);
    
        return response()->json($vehiculo, 201);
    }
    

    /**
     * Display the specified resource.
     */
    public function show($placa)
    {
        $vehiculo = Vehiculo::where('placa',$placa)->first();
        if(!$placa){
            return response()->json(['mensaje'=>'placa no encontrada'],404);

        }
        return response()->json($placa);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehiculo $vehiculo)
    {
        //
    }
}
