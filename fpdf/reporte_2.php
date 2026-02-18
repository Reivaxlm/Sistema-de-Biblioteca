<?php
    include("fpdf.php");
    include("../conexion.php");

    $sql = $_POST['reporte'];


   /* $sql = "SELECT per.nombre_persona, l.codigo_libro, l.nombre_libro, pre.fecha_retiro, pre.fecha_entrega
    FROM persona per, libro l, prestamo pre
    WHERE pre.codigo_libro = l.codigo_libro AND per.cedula_persona = pre.cedula_persona  AND pre.fecha_entrega < CURRENT_TIMESTAMP() ANd estatus = 1";
    */
    class PDF extends FPDF
{
    //Cabecera de página
    function Header()
   {
    //Logo
        //$this->Image("leon.jpg" , 10 ,8, 35 , 38 , "JPG" ,"http://www.mipagina.com");
    //Arial bold 15
        $this->SetFont('Arial','B',15);
    //Movernos a la derecha
        $this->Cell(60);
    //Título
        $this->Cell(60,10,'Prestamos',0,0,'C');
    //Salto de línea
        $this->Ln(20);
      
   }
   
   //Pie de página
   function Footer()
   {
    //Posición: a 1,5 cm del final
    $this->SetY(-15);
    //Arial italic 8
    $this->SetFont('Arial','I',8);
    //Número de página
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
   }


    /* ";
*/







   //Tabla simple
   function TablaSimple()
   {

    global $sql, $conn, $resultado;

    $resultado = $conn->query($sql);
    
    //Cabecera
    while($row = $resultado->fetch_assoc()){
        
     
   
      $this->Cell(10,10,"$row[id_prestamo]",1);
      $this->Cell(30,10,"$row[nombre_persona]",1);
      $this->Cell(50,10,"$row[nombre_usuario]",1);
      $this->Cell(32,10,"$row[fecha_retiro]",1);
      $this->Cell(32,10,"$row[fecha_entrega]",1);
        $this->Cell(10,10,"$row[estatus]",1);
        $this->Ln();
    }
   }
}



$pdf=new PDF();
//Títulos de las columnas
$header=array('ID','Persona','Atendidio por','fecha Retiro', 'fecha entrega');
$pdf->AliasNbPages();
//Primera página
$pdf->AddPage();
$pdf->SetY(50);
//$pdf->AddPage();
$pdf->TablaSimple();

$pdf->Output('I','Reporte','.pdf')

?>
