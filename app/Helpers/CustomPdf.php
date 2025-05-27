<?php

use Codedge\Fpdf\Fpdf\Fpdf;

class CustomPdf extends Fpdf
{
    protected $widths;
    protected $aligns;
    protected $cfonts;
    protected $showFooter = 1;
    var $angle=0;
    var $borders;
    
    function showFooter($action) : void {
        $this->showFooter = $action;
    }
    function Footer(): void{
        if($this->showFooter == 1){
            $this->SetXY(10,-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 5, $this->PageNo().'/{nb}', 0, 0, 'C');
        }
        else if($this->showFooter == 2){
            $this->SetXY(10,-15);
            $this->SetFont('Arial', 'I', 8);

            $this->SetFillColor(255,255,255);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, 'C.E.', 0, 0);

            $this->SetFillColor(255,0,0);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, 'Emergencia', 0, 0);

            $this->SetFillColor(255, 192, 0);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Hospi/C.E.'), 0, 0);

            $this->SetFillColor(0,176,240);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Centro QX'), 0, 0);

            $this->SetFillColor(112,48,160);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Telemedicina'), 0, 0);

            $this->SetFillColor(255,204,255);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Salud Ocup.'), 0, 0);

            $this->SetFillColor(0,176,80);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Triaje'), 0, 0);

            $this->ln();

            $this->SetFillColor(166,166,166);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('P.S. Villa Lourdes'), 0, 0);

            $this->SetFillColor(235,241,222);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('P.S. Mejia'), 0, 0);

            $this->SetFillColor(148,138,84);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('C.S. Matarani'), 0, 0);

            $this->SetFillColor(255, 255, 204);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Mañana Red'), 0, 0);

            $this->SetFillColor(183, 236, 255);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Guardia Adm.'), 0, 0);

            $this->SetFillColor(144, 96, 48);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Mañana Adm.'), 0, 0);

            $this->SetFillColor(102,255,51);
            $this->Cell(5, 5, '', 1, 0, 'C', 1);
            $this->Cell(30, 5, encoding('Visita de seguimiento'), 0, 0);

            $this->Cell(32, 5, $this->PageNo().'/{nb}', 0, 0, 'R');
        }
    }

    function SetWidths($w): void {
        $this->widths = $w;
    }

    function SetAligns($a): void {
        $this->aligns = $a;
    }
    function SetFonts($f) : void {
        $this->cfonts = $f;
    }
    function SetBorders($b)
    {
        $this->borders=$b;
    }

    function Row($data,$height = 4, $border = 0, $fillColor = 0): void {
        // Calculate the height of the row
        $nb = 0;
        for($i=0;$i<count($data);$i++)
            $nb = max($nb,$this->NbLines($this->widths[$i],$data[$i]));
        $h = $height*$nb;
        
        // Issue a page break first if needed
        $this->CheckPageBreak($h);
        // Draw the cells of the row
        for($i=0;$i<count($data);$i++)
        {
            $f = isset($this->cfonts[$i]) ? $this->cfonts[$i] : '';
            if(!empty($f)){
                $this->SetFont($f[0], $f[1]);
            }
            $w = $this->widths[$i];
            $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
            // Save the current position
            $x = $this->GetX();
            $y = $this->GetY();
            // Draw the border
            if(isset($this->borders[$i])){
                if($this->borders[$i] == 1)
                    $this->Rect($x,$y,$w,$h);
            }else{
                $this->Rect($x,$y,$w,$h);
            }
            // Print the text
            $this->MultiCell($w, $height, encoding($data[$i]),$border,$a, $fillColor);
            // Put the position to the right of the cell
            $this->SetXY($x+$w,$y);
        }
        // Go to the next line
        $this->Ln($h);
    }

    function CheckPageBreak($h): void
    {
        // If the height h would cause an overflow, add a new page immediately
        if($this->GetY()+$h>$this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);
    }

    function NbLines($w, $txt)
    {
        // Compute the number of lines a MultiCell of width w will take
        if(!isset($this->CurrentFont))
            $this->Error('No font has been set');
        $cw = $this->CurrentFont['cw'];
        if($w==0)
            $w = $this->w-$this->rMargin-$this->x;
        $wmax = ($w-2*$this->cMargin)*1000/$this->FontSize;
        $s = str_replace("\r",'',(string)$txt);
        $nb = strlen($s);
        if($nb>0 && $s[$nb-1]=="\n")
            $nb--;
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while($i<$nb)
        {
            $c = $s[$i];
            if($c=="\n")
            {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if($c==' ')
                $sep = $i;
            $l += $cw[$c];
            if($l>$wmax)
            {
                if($sep==-1)
                {
                    if($i==$j)
                        $i++;
                }
                else
                    $i = $sep+1;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            }
            else
                $i++;
        }
        return $nl;
    }
    
    function TextWithDirection($x, $y, $txt, $direction='R'){
        if ($direction=='R')
            $s=sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET',1,0,0,1,$x*$this->k,($this->h-$y)*$this->k,$this->_escape($txt));
        elseif ($direction=='L')
            $s=sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET',-1,0,0,-1,$x*$this->k,($this->h-$y)*$this->k,$this->_escape($txt));
        elseif ($direction=='U')
            $s=sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET',0,1,-1,0,$x*$this->k,($this->h-$y)*$this->k,$this->_escape($txt));
        elseif ($direction=='D')
            $s=sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET',0,-1,1,0,$x*$this->k,($this->h-$y)*$this->k,$this->_escape($txt));
        else
            $s=sprintf('BT %.2F %.2F Td (%s) Tj ET',$x*$this->k,($this->h-$y)*$this->k,$this->_escape($txt));
        if ($this->ColorFlag)
            $s='q '.$this->TextColor.' '.$s.' Q';
        $this->_out($s);
    }
    function Rotate($angle,$x=-1,$y=-1)
    {
        if($x==-1)
            $x=$this->x;
        if($y==-1)
            $y=$this->y;
        if($this->angle!=0)
            $this->_out('Q');
        $this->angle=$angle;
        if($angle!=0)
        {
            $angle*=M_PI/180;
            $c=cos($angle);
            $s=sin($angle);
            $cx=$x*$this->k;
            $cy=($this->h-$y)*$this->k;
            $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm 1 0 0 1 %.2F %.2F cm',$c,$s,-$s,$c,$cx,$cy,-$cx,-$cy));
        }
    }
    function RotatedText($x,$y,$txt,$angle)
    {
        //Text rotated around its origin
        $this->Rotate($angle,$x,$y);
        $this->Text($x,$y,$txt);
        $this->Rotate(0);
    }

    function setBold($type) : void {
        $this->setFont('', ($type ? 'B' : ''));
    }
    function setTextColorType($type = "") : void {
        if($type == "primary"){
            $this->SetTextColor(115,103,240);
        }else if($type == 'danger'){
            $this->SetTextColor(234,84,85);
        }else{
            $this->SetTextColor(0,0,0);
        }
    }
}
?>