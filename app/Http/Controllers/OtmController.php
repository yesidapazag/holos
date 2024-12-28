<?php

namespace App\Http\Controllers;

use App\Models\OtmEstadoEquipo;
use App\Models\OtmModalidadAtencion;
use App\Models\OtmPrioridad;
use App\Models\OtmRegistro;
use App\Models\OtmTipoMantenimiento;
use App\Models\Parametros;
use CustomPdf;
use Illuminate\Http\Request;

class OtmController extends Controller
{
    function pdf($idOtm) {

        $otm = OtmRegistro::with('servicioAtiende', 'servicioSolicita', 'equipo','registra','solicita.cargo', 'servicioSolicita',
                                'recepciona.cargo', 'trabajoRealizado','manoObra.empleado','productos','productos.tipo','productos.unidadMedida')
                            ->find($idOtm);
        abort_unless($otm, 404, 'OTM no encontrado');
                
        $estadosEquipo = OtmEstadoEquipo::all();
        $prioridad = OtmPrioridad::all();
        $tipoMantenimiento = OtmTipoMantenimiento::all();
        $modalidadAtencion = OtmModalidadAtencion::all();
        $parametros = Parametros::all()->toArray();

        $title = 'Orden de Trabajo de Mantenimiento';

        $s1 = 12;
        $s2 = 10;
        $s3 = 8;
        $s4 = 7;
        /*277*/
        $h = 5;
        $h1 = 6;
        $h2 = 8;
        $h3 = 12;

        $pdf = new CustomPdf('P', 'mm', 'A4');

        $pdf->AddPage();
        $pdf->AliasNbPages();
        $pdf->showFooter(1);
        $pdf->SetTitle(encoding($title));
        $pdf->setFont('Arial', 'B', $s1);
        $pdf->setFillColor(230,230,230);
        //$pdf->setFontSize($s1);
        $pdf->Cell(0, $h, $parametros[0]['valor'], 0, 1, 'C');

        $pdf->SetFont('Arial', '', $s3);
        $pdf->Cell(190,4, encoding(delEspacioNumeroInicial($otm->servicioAtiende->descripcion)),0,1,'C');

        $pdf->SetFont('Arial', 'B', $s1);

        $pdf->Ln(5);

        $pdf->Cell(190,8, 'ORDEN DE TRABAJO DE MANTENIMIENTO',0,1,'C');
        //
        $pdf->SetFont('Arial', 'B', $s2);
        $pdf->Cell(90,$h,'DEPENDENCIA DE SALUD',1,0,'C',1);
        $pdf->Cell(10,$h,"",0,0,'C');
        $pdf->Cell(22,$h,encoding('N°'),1,0,'C',1);
        $pdf->Cell(22,$h,'DIA',1,0,'C',1);
        $pdf->Cell(22,$h,'MES',1,0,'C',1);
        $pdf->Cell(22,$h,encoding('AÑO'),1,0,'C',1);
        //
        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s2);
        $fecha = explode("-", $otm->fecha);
        $pdf->Cell(90,$h,encoding($parametros[0]['valor']),1,0,'C');
        $pdf->Cell(10,$h,"",0,0,'C');
        $pdf->Cell(22,$h,$otm->strNumero(),1,0,'C');
        $pdf->Cell(22,$h,$fecha[2],1,0,'C');
        $pdf->Cell(22,$h,$fecha[1],1,0,'C');
        $pdf->Cell(22,$h,$fecha[0],1,0,'C');
        //
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(90,$h,'AREA USUARIA',1,0,'C',1);
        $pdf->Cell(100,$h,encoding('UBICACIÓN FISICA'),1,0,'C',1);
        //
        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);
        $pdf->Cell(90,$h,encoding(delEspacioNumeroInicial($otm->servicioSolicita->descripcion)),1,0,'C');
        $pdf->Cell(100,$h,encoding(substr($otm->ubicFisica, 0, 70)),1,0,'C');
        //
        //
        $pdf->Ln(10);
        $campos = [
                    ["ancho" => 70, "cabecera" => "DENOMINACION DEL EQUIPO", "cuerpo" => $otm->equipo->denominacion],
                    ["ancho" => 30, "cabecera" => "MARCA", "cuerpo" => $otm->equipo->marca],
                    ["ancho" => 30, "cabecera" => "MODELO", "cuerpo" => $otm->equipo->modelo],
                    ["ancho" => 30, "cabecera" => "SERIE", "cuerpo" => $otm->equipo->serie],
                    ["ancho" => 30, "cabecera" => "COD. PATRIMONIAL", "cuerpo" => $otm->equipo->codPatrimonial]
                ];
        $pdf->SetFont('Arial', 'B', $s3);

        foreach ($campos as $key => $value) 
            $pdf->Cell($value["ancho"],$h,encoding($value["cabecera"]),1,0,'C',1);

        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);
        
        $pdf->SetAligns(['C','C','C','C', 'C']);
        $pdf->SetWidths([$campos[0]["ancho"], $campos[1]["ancho"], $campos[2]["ancho"], $campos[3]["ancho"], $campos[4]["ancho"]]);
        $pdf->Row([$campos[0]["cuerpo"], $campos[1]["cuerpo"], $campos[2]["cuerpo"], $campos[3]["cuerpo"], $campos[4]["cuerpo"]]);

        //
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(140,$h, "PROBLEMA PRESENTADO EN EL EQUIPO",1,0,'C',1);
        $pdf->Cell(10,$h,"",0,0,'C');
        $pdf->Cell(40,$h,"ESTADO INICIAL",1,0,'C',1);
        //
        $pdf->Ln();
        $posY = $pdf->getY();
        $pdf->SetFont('Arial', '', $s3);
        $pdf->SetWidths([140]);
        $pdf->SetAligns(['L']);
        $pdf->Row([$otm->descripcionProblema]);
        $posY2 = $pdf->getY();
        //

        foreach ($estadosEquipo as $key => $value) {
            $pdf->SetXY(160, $posY);
            $pdf->SetFont('Arial', '', $s3);
            $pdf->Cell(34,$h,encoding(strtoupper($value->descripcion)),1,0,'L');
            $marca = $value->id == $otm->idEstadoInicial ? "X" : "";
            $pdf->SetFont('Arial', '', $s1);
            $pdf->Cell(6, $h, $marca,1 ,1 ,'C');
            $posY = $pdf->getY();
        }

        $pdf->SetY($posY > $posY2 ? $posY : $posY2);

        //

        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', $s3);

        $cabText = [($otm->idTicket == null ? "FIRMA Y SELLO" : "NOMBRES Y APELLIDOS"), "FECHA"];
        $cabAncho = [60, 30];
        for ($j=0; $j < 2; $j++) { 
            $completa = $j == 0 ? "SOLICITANTE" : "RECEPCION";
            $completa2 = $j == 0 ? "SOLICITA" : "RECEPCION";
            for ($i=0; $i < COUNT($cabText); $i++){
                $titulo = $i == 0 ? $cabText[$i]." ".$completa : $cabText[$i]." ".$completa2;
                $pdf->Cell($cabAncho[$i],$h,encoding($titulo),1,0,'C',1);
            }
            $pdf->Cell(10,$h,"",0,0,'C');
        }
        //

        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);

        if(!is_null($otm->idRecepciona)){
            $txtRecepciona = $otm->recepciona->nombreCompleto()."\n".$otm->recepciona->cargo->descripcion;
            $txtFechaRecepciona = date('d/m/Y', strtotime($otm->fechaRecepciona))."\n".
                                    date('h:i a', strtotime($otm->fechaRecepciona));
        }else{
            $txtRecepciona = "Pendiente de recepción";
            $txtFechaRecepciona = "--/--/----\n--:-- --";
        }

        $pdf->SetWidths([60, 30, 10, 60, 30]);
        $pdf->SetBorders([1, 1, 0, 1, 1]);
        $pdf->SetAligns(["C", "C", "C", "C" ,"C"]);

        $txtSolicita = $otm->solicita->nombreCompleto()."\n".$otm->solicita->cargo->descripcion;
        $txtFechaSolciita = date('d/m/Y', strtotime($otm->fechaSolicita))."\n".
                            date('h:i a', strtotime($otm->fechaSolicita));

        $pdf->Row([$txtSolicita, $txtFechaSolciita, "", $txtRecepciona, $txtFechaRecepciona]);
        $pdf->Ln();
        //
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(110,$h,encoding("DIAGNOSTICO TÉCNICO"),1,0,'C',1);
        $posY = $pdf->GetY();

        //
        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);
        $pdf->SetWidths([110]);
        $pdf->Row([$otm->diagTecnico]);
        //
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(110,$h,encoding("ENCARGADO DEL MANTENIMIENTO"),1,0,'C',1);
        //
        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);

        $pdf->SetWidths([110]);

        $pdf->Row([ucwords(strtolower($otm->registra->nombreCompleto()))]);

        $posY1 = $pdf->getY();

        //
        
        $pdf->SetY($posY);
        $pdf->SetLeftMargin(130);
        $pdf->SetWidths(array(40));
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(40,$h * $prioridad->count(),"PRIORIDAD",1,1,'C',1);
        $pdf->SetAligns(array('C'));
        $pdf->Row(array("TIPO DE MANTENIMIENTO"),$h * $tipoMantenimiento->count(),1,1);  
        $pdf->Row(array("MODALIDAD DE ATENCION"),$h * $modalidadAtencion->count(),1,1);  
        //dd($h*$tipoMantenimiento->count());

        $pdf->SetY($posY);
        $pdf->SetLeftMargin(170);

        $pdf->SetFont('Arial', '', $s3);
        foreach ($prioridad as $key => $value) {
            $text = $value->id == $otm->idPrioridad ? "X" : "";
            $pdf->SetFont('Arial', '', $s3);
            $pdf->Cell(24,$h,encoding($value->descripcion),1,0,'L');
            $pdf->SetFont('Arial', '', $s2);
            $pdf->Cell(6,$h,$text,1,1,'C');
        }
        foreach ($tipoMantenimiento as $key => $value) {
            $text = $value->id == $otm->idTipoMantenimiento ? "X" : "";
            $pdf->SetFont('Arial', '', $s3);
            $pdf->Cell(24,$h,encoding($value->descripcion),1,0,'L');  
            $pdf->SetFont('Arial', '', $s2);
            $pdf->Cell(6,$h,$text,1,1,'C');
        }
        foreach ($modalidadAtencion as $key => $value) {
            $text = $value->id == $otm->idModalidadAtencion ? "X" : "";
            $pdf->SetFont('Arial', '', $s3);
            $pdf->Cell(24,$h,encoding($value->descripcion),1,0,'L');  
            $pdf->SetFont('Arial', '', $s2);
            $pdf->Cell(6,$h,$text,1,1,'C');
        }
        $posY2 = $pdf->getY();
        
        $posY = $posY1 > $posY2 ? $posY1 : $posY2;

        $pdf->SetY($posY);
        //
        $pdf->SetLeftMargin(10);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(190,$h, encoding("DESCRIPCION DEL TRABAJO REALIZADO"),1,1,'C',1);
        $pdf->SetFont('Arial', '', $s3);
        $pdf->SetWidths([190]);
        $pdf->SetAligns(['L']);
        foreach ($otm->trabajoRealizado as $key => $value)
            $pdf->Row([($key + 1).".- ".$value->descripcion]);
        //
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', $s3);

        $cabText = ["FECHA DE INICIO", "FECHA DE TERMINO", "GARANTIA DEL SERVICIO", "COSTO DEL SERVICIO"];
        $bodyText = [
            date('d/m/Y h:i a', strtotime($otm->fechaInicio)), 
            date('d/m/Y h:i a', strtotime($otm->fechaFin)), 
            $otm->garantia, 
            price($otm->costoTotal)
        ];
        
        $ancho = 40;
        $separacion = 10;

        foreach ($cabText as $key => $text) {
            $pdf->Cell($ancho,$h,encoding($text),1,0,'C',1);
            $pdf->Cell($separacion,$h,"",0,0,'C');
        }
        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);
        foreach ($bodyText as $key => $text) {
            $pdf->Cell($ancho,$h,encoding($text),1,0,'C');
            $pdf->Cell($separacion,$h,"",0,0,'C');
        }
        //
        if($pdf->getY() > 240)
            $pdf->AddPage(); // page break.
        $pdf->Ln(10);
        $pdf->setBold(true);
        $posY = $pdf->getY();
        $pdf->Cell(140,$h,encoding("RECOMENDACIONES DE USO Y MANTENIMIENTO"),1,1,'C',1);
        $pdf->SetWidths(array(140));
        $pdf->setBold(false);
        $pdf->Row(array($otm->recomendaciones));

        $pdf->setBold(true);
        $pdf->SetLeftMargin(160);
        $pdf->SetY($posY);
        $pdf->Cell(40,$h,encoding("ESTADO FINAL"),1,0,'C',1);
        $pdf->Ln();
        
        foreach ($estadosEquipo as $key => $value) {
            $pdf->setBold(false);
            $pdf->SetFontSize($s3);
            $pdf->Cell(34,$h,encoding(strtoupper($value->descripcion)),1,0,'L');
            $marca = $value->id == $otm->idEstadoFinal ? "X" : "";
            $pdf->SetFontSize($s2);
            $pdf->Cell(6,$h,$marca,1,1,'C');
            $posY = $pdf->getY();
        }
        
        $pdf->SetLeftMargin(10);
        $pdf->Ln();

        if ($pdf->PageNo() == 1) {
            $pdf->AddPage(); // Salto de página
        }
        //
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(190,$h,encoding("MANO DE OBRA (M.O.)"),1,0,'C',1);

        $anchos = [115, 25, 25, 25];
        $aligns = ["L", "C", "R", "R"];
        $cabeceras = ["PERSONAL", "HH", "VALOR HH", "COSTO M.O."];
        $pdf->Ln();
        foreach ($cabeceras as $key => $value) 
            $pdf->Cell($anchos[$key],$h,encoding($value),1,0,'C',1);

        $pdf->SetFont('Arial', '', $s3);
        $pdf->Ln();
        $pdf->SetBorders(array(1,1,1,1));
        $pdf->SetWidths($anchos);
        $pdf->SetAligns($aligns);
        foreach ($otm->manoObra as $key => $value) {
            $hh = ($value->horas > 0 ? $value->horas.' hrs ' : '').$value->minutos.' min';

            $pdf->Row(
                [
                    $value->empleado->nombreCompleto(), 
                    $hh, 
                    price($value->costoHora), 
                    price($value->total)
                ]
            );
        }
        //
        $pdf->Cell(165,$h, encoding("COSTO POR MANO DE OBRA S/. "),0,0,'R');
        $pdf->Cell(25,$h, $otm->costoManoObra,1,0,'R');
        //
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(190, $h, encoding("REPUESTOS Y MATERIALES"), 1, 0, 'C', 1);
        $arrCab = ["DESCRIPCION DEL BIEN", "TIPO", "MARCA", "U.M.", "CANT", "C/U S/", "SUB TOTAL S/"];
        $arrAlig = ["L", "L", "L", "C", "C", "R", "R"];
        $arrAncho = [75, 25, 20, 20, 10, 20, 20];
        $pdf->Ln();
        foreach ($arrCab as $key => $value) 
            $pdf->Cell($arrAncho[$key],$h,encoding($value),1,0,'C',1);

        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);
        
        $pdf->SetWidths($arrAncho);
        $pdf->SetAligns($arrAlig);
        foreach ($otm->productos as $key => $value){
            //$prod = $value->producto;
            $pdf->Row(
                [
                    $value->productoNombre, 
                    $value->tipo->descripcion, 
                    $value->marca, 
                    $value->unidadMedida->descripcion, 
                    (int) $value->cantidad, 
                    price($value->precio), 
                    price($value->total)
                ]
            );
        }
        //
        $pdf->Cell(170,$h,encoding("COSTO TOTAL S/"),0,0,'R');
        $pdf->Cell(20,$h,price($otm->costoMateriales),1,0,'R');
        //
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', $s3);
        $pdf->Cell(190,$h,encoding("COSTO TOTAL S/"),1,0,'C',1);
        //
        $pdf->Ln();
        $pdf->SetFont('Arial', '', $s3);
        $arrDetas = array(array("descripcion" => "COSTOS POR MANO DE OBRA", "valor" => price($otm->costoManoObra)),
                            array("descripcion" => "COSTOS POR REPUESTOS, ACCESORIOS Y MATERIALES", "valor" => price($otm->costoMateriales)),
                            array("descripcion" => "OTROS GASTOS: ".$otm->detalleOtrosCostos, "valor" => price($otm->costoOtros)));
        $arrAncho = [170, 20];
        $pdf->SetWidths($arrAncho);
        $pdf->SetAligns(["L", "R"]);
        foreach ($arrDetas as $key => $arr)
            $pdf->Row(array($arr["descripcion"], $arr["valor"]));
        
        $pdf->Cell(170,$h,encoding("TOTAL GENERAL S/"),0,0,'R');
        $pdf->Cell(20,$h,price($otm->costoTotal),1,0,'R');
        //
        if($otm->observaciones != ""){
            $pdf->Ln(10);
            $pdf->SetFont('Arial', '', $s3);
            $pdf->MultiCell(190, $h, encoding('Observaciones: '.$otm->observaciones));
        }

        //
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', $s4);
        /*
        $pdf->Cell(63.3,$h,"EJECUTOR DE MANTENIMIENTO",1,0,'C',1);
        if($otm->idTicket != ""){
            $pdf->Cell(63.3,$h,"USUARIO",1,0,'C',1);
        }else{
            $pdf->Cell(63.3,$h,"",0,0,'R');
        }
        $pdf->Cell(63.3,$h,utf8_decode("V° B° RESPONSABLE MANTTO."),1,1,'C',1);
        */
        $pdf->Ln();
        $pdf->SetWidths(array(95.5, 94.5));
        $pdf->SetAligns(array("C", "C"));
        //$pdf->Row(array("RESPONSABLE DE MANTENIMIENTO", "JEFE DE AREA", "SUPERVISOR", "V° B° JEFE DE MANTTO."), 5, 1, 1);
        $pdf->Row(array("RESPONSABLE DE MANTENIMIENTO", "JEFE DE AREA"), 5, 1, 1);
        //
        $pdf->SetFont('Arial', '', $s4);

///////////////////////////
        $pdf->SetWidths(array(95.5, 94.5));
        $pdf->SetAligns(array("C", "C"));        
        
        $txtResponsable = ucwords(strtolower($otm->registra->nombreCompleto()));
        $txtJefeArea = ucwords(strtolower($otm->jefeArea?->nombreCompleto()));
        $pdf->Row(array($txtResponsable, $txtJefeArea));
        


        $pdf->Output('I', encoding($title).'.pdf');
        exit();
        
    }
}
