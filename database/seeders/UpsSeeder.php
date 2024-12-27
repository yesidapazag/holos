<?php

namespace Database\Seeders;

use App\Models\Ups;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            'ADMINISTRACION',
            'ALMACEN',
            'ANATOMÍA PATOLÓGICA',
            'CADENA DE FRIO',
            'CENTRAL DE ESTERILIZACIÓN',
            'CENTRO OBSTÉTRICO',
            'CENTRO QIRÚRGICO',
            'COMEDOR - NUTRICION Y DIETETICA',
            'CONSULTA EXTERNA',
            'CONSULTORIO EXTERNO TBC/VIH',
            'DIAGNÓSTICO POR IMÁGENES',
            'DIRECCION GENERAL',
            'EMERGENCIA',
            'EMERGENCIA - GARITAS',
            'FARMACIA',
            'GESTION DE LA INFORMACION',
            'HEMOTERAPIA',
            'HOSPITALIZACIÓN',
            'IMAGENOLOGIA',
            'LABORATORIO',
            'LAVANDERÍA',
            'MANTENIMIENTO - TALLER GENERAL',
            'MEDICINA FÍSICA Y REHABILITACIÓN ',
            'NUTRICIÓN Y DIETÉTICA',
            'PATOLOGÍA CLÍNICA',
            'PROGRAMA DE CONTROL ITS',
            'SALA DE USOS MULTIPLES',
            'SALUD AMBIENTAL',
            'TBC'
        ];

        foreach ($datas as $value) {
            Ups::create(['descripcion' => $value]);
        }
    }
}
