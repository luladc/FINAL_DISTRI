<?php

namespace App\Http\Controllers;

use App\Models\Despacho;
use Illuminate\Http\Request;

class DespachoController extends Controller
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
        $despacho = despacho::create([
            'cod'        => $request->input('cod', 'skfh7'),
            'placa' => $request->input('placa', 'ENC-' . rand(100, 999)),
            'estacion'    => $request->input('estacion','norte'),
            'tipo_combustible'        => $request->input('tipo_combustible', 'diesel'),
            'litros'           => $request->input('litros', 9,0),
            'monto'     => $request->input('monto', 180.0),
            'hora'      => $request->input('hora', '13:00'),
            'fecha'      => $request->input('fecha', '2023-05-02'),
        ]);
    
        return response()->json($vehiculo, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($cod)
    {
        $despacho = Despacho::where('cod',$cod)->first();
        if(!$cod){
            return response()->json(['mensaje'=>'cod no encontrado'],404);

        }
        return response()->json($cod);

    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Despacho $despacho)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Despacho $despacho)
    {
        //
    }
}
