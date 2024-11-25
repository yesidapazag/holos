<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use Illuminate\Support\Facades\DB;

class EquipoController extends Controller
{
    
    function buscarEquipo( Request $request ) {
        /* 
        $buscar = $request->get('search');
        //dd($request->all());
        $equipos = Equipo::when(!empty($buscar), function($q) use ($buscar){
                                    $q->search($buscar)->get();
                                })
                                ->with('ambiente','servicio','tipoEquipo')
                                ->get()->map(function($item){
                                    $resp['id']             = $item->id;
                                    $resp['text']           = $item->denominacion;
                                    $resp['marca']          = $item->marca;
                                    $resp['modelo']         = $item->modelo;
                                    $resp['serie']          = $item->serie;
                                    $resp['codPatrimonial'] = $item->codPatrimonial;
                                    $resp['ambiente']       = $item->ambiente ? $item->ambiente->descripcion : null;
                                    $resp['servicio']        = $item->servicio ? $item->servicio->descripcion : null;
                                    $resp['tipoEquipo']     = $item->tipoEquipo ? $item->tipoEquipo->descripcion : null;

                                    return $resp;
                                });
        return response()->json([
            'results' => $equipos
        ]); */

        $search = $request->get('q');
        $servicio = $request->get('s');

        $equipos = Equipo::with('ambiente','servicio','tipoEquipo')
                            ->when(!empty($search), function($q) use ($search){
                                $q->search($search);
                            })
                            ->where('idServicio', $servicio)
                            ->get();

        return response()->json([
            'total_count' => $equipos->count(),
            'items' => $equipos->map(function($item){
                $resp['id']             = $item->id;
                $resp['text']           = $item->codPatrimonial.' | '.$item->denominacion;
                $resp['marca']          = $item->marca;
                $resp['denominacion']   = $item->denominacion;
                $resp['modelo']         = $item->modelo;
                $resp['serie']          = $item->serie;
                $resp['codPatrimonial'] = $item->codPatrimonial;
                $resp['ambiente']       = $item->ambiente ? $item->ambiente->descripcion : '';
                $resp['servicio']        = $item->servicio ? $item->servicio->descripcion : '';
                $resp['tipoEquipo']     = $item->tipoEquipo ? $item->tipoEquipo->descripcion : '';
                return $resp;
            })
        ]);


    }
}
