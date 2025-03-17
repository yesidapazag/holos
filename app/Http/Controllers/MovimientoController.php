<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Parametros;
use App\Repository\MovimientoRepository;
use CustomPdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    private MovimientoRepository $movimientoRepository;

    public function __construct(MovimientoRepository $movimientoRepository) {
        $this->movimientoRepository = $movimientoRepository;
    }

    /* function kardex(Request $request): JsonResponse {
        $search = is_null($request->get('q')) ? '' : $request->get('q');
        
        $items = $this->movimientoRepository->buscarEmpleado($search);

        return response()->json([
            'items' => $items,
            'total_count' => count($items)
        ]);
    } */
    function pdf($idMovimiento) {
        
        $movimiento = Movimiento::withTrashed()->with(['origen', 'destino', 'empleado','detalles.producto','detalles.unidadMedida'])->find($idMovimiento);
        
        if(is_null($movimiento)){
            return redirect('almacen/entradas');
        }
        $parametros = Parametros::all()->toArray();

        
        $titulo = ($movimiento->tipoMov == 'E' ? 'NOTA DE INGRESO' : 'NOTA DE SALIDA').' - '.$movimiento->getNumberStr();

        $size1 = 12;
        $size2 = 9;
        $size3 = 7;
        /*277*/
        /*190*/
        $h = 5;
        $h2 = 6;
        $h3 = 8;


        $pdf = new CustomPdf('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->AliasNbPages();
        $pdf->showFooter(1);
        $pdf->SetFont('Arial');
        $pdf->SetTitle(encoding($titulo));
        $this->cabeceraPdf($pdf, $h, $h3, $size1, $size2, $parametros, $movimiento);

        foreach ($movimiento->detalles as $key => $item) {
            $pdf->Cell(110, $h, encoding('('.$item->producto->codigo.') '.$item->producto->descripcion), 'B');
            $pdf->Cell(30, $h, encoding($item->unidadMedida->descripcion), 'B',0,'C');
            $pdf->Cell(15, $h, format_decimales($item->cantidad), 'B',0,'C');
            $pdf->Cell(15, $h, format_decimales($item->precio), 'B',0,'R');
            $pdf->Cell(20, $h, format_decimales($item->total), 'B',0,'R');
            $pdf->Ln();
        }
        $pdf->Cell(170, $h, '');
        $pdf->Cell(20, $h, 'S/ '.format_decimales($movimiento->total), 1,0,'R');
        $pdf->Ln();

        /* $pdf->SetXY(10,-35);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell(95, 5, 'asdasd', 1, 0, 'C'); */


        $pdf->Output('I', encoding($titulo).'.pdf');
        exit();
    }
    function cabeceraPdf($pdf, $h, $h3, $size1, $size2, $parametros, $movimiento) : void {

        $tipo = $movimiento->tipoMov;

        $pdf->setFontSize($size1);

        $pdf->setFont('Arial');
        $pdf->setBold(true);
        $pdf->SetFillColor(247,201,91);
        $pdf->Cell(0, $h, $parametros[0]['valor'], 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->Cell(0, $h, $movimiento->tipoMov == 'E' ? 'NOTA DE INGRESO' : 'NOTA DE SALIDA', 0, 1, 'C');
        $pdf->setFontSize($size2);
        $pdf->Ln(2);
        $pdf->Cell(23, $h, 'Alm. '.($tipo == 'E' ? 'Destino: ' : 'Origen: '));
        $pdf->SetBold(false);
        $pdf->Cell(117, $h, encoding($tipo == 'E' ? $movimiento->destino->descripcion : $movimiento->origen->descripcion));
        $pdf->SetBold(true);
        $pdf->Cell(30, $h, encoding('N° Movimiento: '));
        $pdf->SetBold(false);
        $pdf->Cell(20, $h, $movimiento->getNumberStr(), 0, 1, 'R');

        $pdf->SetBold(true);
        $pdf->Cell(23, $h, 'Alm. '.($tipo == 'S' ? 'Destino: ' : 'Origen: '));
        $pdf->SetBold(false);
        $alm2 = $tipo == 'S' ? ($movimiento->destino->descripcion ?? '----') : ($movimiento->origen->descripcion ?? '----');
        $pdf->Cell(117, $h, encoding($alm2));
        $pdf->SetBold(true);
        $pdf->Cell(30, $h, encoding('Fecha Mov: '));
        $pdf->SetBold(false);
        $pdf->Cell(20, $h, date('d/m/Y', strtotime($movimiento->fecha)), 0, 1, 'R');

        if(!empty($movimiento->observaciones))
            $pdf->Multicell(0, $h, encoding($movimiento->observaciones));
        if(!is_null($movimiento->empleado))
            $pdf->Cell(0, $h, encoding('Personal Recepciona: '. $movimiento->empleado->nombreCompleto()), 0, 1);

        $pdf->SetBold(true);
        $pdf->Cell(110, $h, 'PRODUCTO', 1);
        $pdf->Cell(30, $h, 'UND.MED.', 1,0,'C');
        $pdf->Cell(15, $h, 'CANT', 1,0,'C');
        $pdf->Cell(15, $h, 'PRECIO', 1,0,'C');
        $pdf->Cell(20, $h, 'TOTAL', 1,0,'C');

        $pdf->SetBold(false);
        $pdf->Ln();
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->SetY(10);
        $pdf->SetLeftMargin(180);

        $pdf->Cell(20, $h, date('d/m/Y'), 0,1,'R');
        $pdf->Cell(20, $h, date('h:i A'), 0,0,'R');

        $pdf->SetXY($x, $y);
        $pdf->SetLeftMargin(10);
        
    }
}
