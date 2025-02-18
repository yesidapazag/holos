<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\EstadoPermiso;
use App\Models\Parametros;
use App\Models\Permiso;
use App\Models\TipoPermiso;
use CustomPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermisoController extends Controller
{
    function misPermisosPdf(Request $request) {
        $from   = $request->get('from');
        $to     = $request->get('to');
        $idTipo   = $request->get('tipo');
        $idEstado = $request->get('estado');

        $permisos = Permiso::with('empleado.departamento','empleado.servicio', 'tipo', 'autoriza')
                            ->where('empleadoId', auth()->user()->id)
                            ->when(!empty($idTipo), function($q) use ($idTipo){
                                $q->where('tipoId', $idTipo);
                            })
                            ->when(!empty($idEstado), function($q) use ($idEstado){
                                $q->where('estadoId', $idEstado);
                            })
                            ->whereBetween(DB::raw("DATE(fechaHoraSalida)"),[$from, $to])
                            ->orderBy('id', 'desc')
                            ->get();

        $empleado = Empleado::find(auth()->user()->id);

        $tipo = $idTipo != "" ? TipoPermiso::find($idTipo)->descripcion : "Todos";
        $estado = $idEstado != "" ? EstadoPermiso::find($idEstado)->descripcion : "Todos";
        
        $titulo = "Registro de salida de personal";


        $parametros = Parametros::all()->toArray();
        $size1 = 12;
        $size2 = 9;
        $size3 = 7;
        /*277*/
        $h = 3;
        $h2 = 6;
        $h3 = 8;

        $pdf = new CustomPdf('P', 'mm', 'A5');
        $pdf->AddPage();
        $pdf->AliasNbPages();
        $pdf->SetTitle(encoding($titulo));

        $pdf->SetFillColor(247,201,91);

        $pdf->setFont('Times');
        $this->cabeceraGeneralPdf($pdf, $h, $h2, $size1, $size2, $size3, $parametros, $empleado, $from, $to, $tipo, $estado);
       

        $pdf->SetWidths([
            12,12,36,25,25,20
        ]);

        foreach ($permisos as $per) {
            if(round($pdf->GetPageHeight(),2)-round($pdf->GetY(),2) <= 31){
                $pdf->AddPage();
                $this->cabeceraGeneralPdf($pdf, $h, $h2, $size1, $size2, $size3, $parametros, $empleado, $from, $to, $tipo, $estado);
            }
            //$pdf->Cell(7, $h2, ($i+1),1,0,'C');

            $x = $pdf->getX();
            $y = $pdf->getY();

            $horaSalida = is_null($per->fechaHoraSalida) ? '--/--/-- --:--' : date('d-m-y H:i', strtotime($per->fechaHoraSalida));
            $horaRetorno = is_null($per->fechaHoraRetorno) ? '--/--/-- --:--' : date('d-m-y H:i', strtotime($per->fechaHoraRetorno));

            $img = false;
            $imagePath = "";
            if(!empty($per->autoriza->firma)){
                $imagePath = public_path('storage/'.$per->autoriza->firma);
                if(file_exists($imagePath)){
                    $img = true;
                }
            }

            $dataRow = [
                $horaSalida,
                $horaRetorno,
                minusculas($per->fundamento),
                minusculas($per->destino),
                minusculas($per->autoriza->nombreCompleto()),
                ''
            ];
            if($img)
                $pdf->Image($imagePath, $pdf->GetX()+110, $pdf->GetY(), 0, 10);

            $pdf->Row($dataRow);
        }

        $pdf->Output('I', encoding($titulo).'.pdf');
        exit();

    }

    function cabeceraGeneralPdf($pdf, $h, $h2, $size1, $size2, $size3, $parametros, $empleado, $from, $to, $tipo, $estado) : void {
        
        $pdf->setFontSize($size2);
        $pdf->setBold(true);
        $pdf->Cell(0, $h2, 'REGISTRO DE SALIDA DE PERSONAL', 0, 1, 'C');
        $logo1Path = public_path('images/LOGO GERESA.png');
        $logo2Path = public_path('images/LOGO ALTO INCLAN_.png');
        $pdf->Image($logo1Path, 10, 2, 0, 15);
        $pdf->Image($logo2Path, 120, 2, 0, 15);
        $pdf->Ln(2);        
        $pdf->setFontSize($size3);
        $pdf->Cell(27, $h, encoding('ESTABLECIMIENTO:'),0,0);
        $pdf->setBold(false);
        $pdf->MultiCell(103, $h, encoding($parametros[0]["valor"]));
        $pdf->setBold(true);
        $pdf->Cell(27, $h, encoding('APELLIDOS Y NOM:'),0,0);
        $pdf->setBold(false);
        $pdf->MultiCell(103, $h, encoding($empleado->nombreCompleto()));

        $pdf->setBold(true);
        $pdf->Cell(12, $h, encoding('UNIDAD:'),0,0);
        $pdf->setBold(false);
        $pdf->Cell(78, $h, encoding($empleado->departamento->descripcion),0,1);
        $pdf->setBold(true);
        $pdf->Cell(12, $h, encoding('FILTROS:'),0,0);
        $pdf->setBold(false);

        $rangoFechas = '('.date('d/m/Y', strtotime($from)).' al '.date('d/m/Y', strtotime($to)).')';
        $pdf->Cell(88, $h, $rangoFechas.' (Tipo: '.$tipo.') (Estado: '.$estado.')',0,1);

        $pdf->Ln(1);
        $pdf->setBold(true);

        $pdf->Cell(12, $h2, "SALIDA",1,0,'C');
        $pdf->Cell(12, $h2, "RETORNO",1,0,'C');
        $pdf->Cell(36, $h2, encoding("OBJETIVO DE LA SALIDA"),1);
        $pdf->Cell(25, $h2, encoding("DESTINO"),1);
        $pdf->Cell(25, $h2, "AUTORIZA SALIDA",1);
        $pdf->Cell(20, $h2, "FIRMA",1);
        $pdf->setBold(false);
        $pdf->Ln();
    }
}
