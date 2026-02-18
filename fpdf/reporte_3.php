<?php
    include("fpdf.php");
    include("../conexion.php");




    /*$sql = "SELECT per.nombre_persona, l.codigo_libro, l.nombre_libro, pre.fecha_retiro, pre.fecha_entrega
    FROM persona per, libro l, prestamo pre
    WHERE pre.codigo_libro = l.codigo_libro AND per.cedula_persona = pre.cedula_persona  AND pre.fecha_entrega < CURRENT_TIMESTAMP() ANd estatus = 1";
    */
    $sql = $_POST['reporte'];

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
        $this->Cell(60,10,'Libros',0,0,'C');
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
    
   
      $this->Cell(20,10,"$row[codigo_libro]",1);
      $this->Cell(60,10,"$row[nombre_libro]",1);
      $this->Cell(10,10,"$row[n_ejemplar]",1);
      $this->Cell(40,10,"$row[nombre]",1);
      $this->Cell(50,10,"$row[nombre_autor]",1);
      $this->Ln();
    }
   }
}



$pdf=new PDF();
//Títulos de las columnas
$header=array('Codigo','Nombre','Ejemplares','Clasificacion', 'Autor');
//Primera página
$pdf->AddPage();
$pdf->SetY(50);
//$pdf->AddPage();
$pdf->TablaSimple();

$pdf->Output('I','Reporte','.pdf')

?>
