<?php
require('fpdf/fpdf.php');
require('conexion.php');

class PDF extends FPDF
{
// Cabecera de página
function Header()
{
    // Logo
    $this->Image('logo2.png',10,8,33);
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Movernos a la derecha
    $this->Cell(80);
    // Título
    $this->SetTextColor(29, 132, 167);
    $this->Cell(30,10,'El Palacio',0,2,'C');
    $this->SetX(0);
    $this->Cell(210,10,'Reporte de ventas',0,1,'C');
    $this->Image('logo.png', 160,8,33);
    //fecha
    $this->SetTextColor(0, 0, 0);
    $this->SetFont('Arial','',10);
    $this->Cell(120);
    $this->Cell(30,10,'Fecha: '.date('d/m/y'),0,0,'C');
    // Salto de línea
    $this->Ln(25);
}

// Pie de página
function Footer()
{
    // Posición: a 1,5 cm del final
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Número de página
    $this->SetTextColor(20, 0, 139);
    $this->Cell(170, 10, 'Todos los derechos para El Palacio', 0, 0, 'C', 0);
		$this->Cell(25, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
}

}


$datos = new Conexion();
$conexion = $datos->conect();
$resul = $conexion->prepare("SELECT * FROM ventas");
$resul->execute();
$datos = $resul->fetchall(PDO::FETCH_ASSOC);

// Creación del objeto de la clase heredada

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetXY(100,10);
$pdf->SetFillColor(230,230,0);
$pdf->SetDrawColor(50, 93, 61);
$pdf->SetFont('Times','',12);
$pdf->Cell(10,10,'No.',1,0);
$pdf->Cell(25,10,'Fecha',1,0);
$pdf->Cell(17,10,'N.Orden',1,0);
$pdf->Cell(25,10,'Producto',1,0);
$pdf->Cell(18,10,'Cantidad',1,0);
$pdf->Cell(20,10,'MDP',1,0);
$pdf->Cell(35,10,'Cliente',1,0);
$pdf->Cell(10,10,'IVA',1,0);
$pdf->Cell(10,10,'Dto',1,0);
$pdf->Cell(15,10,'Total',1,1);
$pdf->SetMargins(10, 10, 10); //MARGENES
$pdf->SetAutoPageBreak(true, 20); //salto de pagina automatico


$pdf->SetFont('Times','',12);
for($i=0;$i<count($datos);$i++){
    
    $pdf->Cell(10,10,$i+1,1,0);
    $pdf->Cell(25,10,$datos[$i]['fecha'],1,0);
    $pdf->Cell(17,10,$datos[$i]['num_orden'],1,0);
    $pdf->Cell(25,10,utf8_decode($datos[$i]['product_vend']),1,0);
    $pdf->Cell(18,10,$datos[$i]['cantidad'],1,0);
    $pdf->Cell(20,10,$datos[$i]['metodo_pago'],1,0);
    $pdf->Cell(35,10,utf8_decode($datos[$i]['cliente']),1,0);
    $pdf->Cell(10,10,'16%',1,0);
    $pdf->Cell(10,10,$datos[$i]['descuento']."%",1,0,);
    $pdf->Cell(15,10,$datos[$i]['precio']."$",1,1,'C');
}

   
$pdf->Output('I','Reporte inmuebles'.'.pdf');  //guarda o envia el documento
?>