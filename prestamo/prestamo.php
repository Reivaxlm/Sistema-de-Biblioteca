<?php

require_once("../conexion.php"); 
class prestamo{

    private $id_prestamo;
    private $cedula_persona;
    private $codigo_libro;
    private $cedula_usuario;
    private $fecha_retiro;
    private $fecha_entrega;
	private $estatus;
    private $bd;

	 public function __construct() 	 {
		$this->bd = $this->bd->Conex();
	 }
	 
	 
	public function get_id_prestamo(){
		return $this->id_prestamo;
	}
	
	public function set_id_prestamo($id_prestamo) {
		$this->id_prestamo=$id_prestamo;	
	}

	public function get_cedula_persona(){
		return $this->cedula_persona;
	}
	
	public function set_cedula_persona($cedula_persona) {
		$this->cedula_persona=$cedula_persona;
	}

	public function get_codigo_libro() 	{
		return $this->codigo_libro;
	}
	
	function set_codigo_libro($codigo_libro) {
		$this->codigo_libro=$codigo_libro;
	}
	
    public function get_cedula_usuario() {
		return $this->cedula_usuario;
	}
	
	function set_cedula_usuario($cedula_usuario) 	{
		$this->cedula_usuario=$cedula_usuario;
	}

    public function get_fecha_retiro() {
		return $this->fecha_retiro;
	}
	
	function set_fecha_retiro($fecha_retiro) {
		$this->fecha_retiro=$fecha_retiro;
	}
    public function get_fecha_entrega() {
		return $this->fecha_entrega;
	}
	
	function set_fecha_entrega($fecha_entrega) {
		$this->fecha_entrega=$fecha_entrega;
	}
	public function get_estatus() {
		return $this->estatus;
	}
	
	function set_estatus($estatus) {
		$this->estatus=$estatus;
	}
	public function incluir() {
		$registro = "INSERT INTO prestamo (id_prestamo,cedula_persona,codigo_libro,cedula_usuario,fecha_retiro,fecha_entrega,estatus) VALUES (:id_prestamo,:cedula_persona,:codigo_libro,:cedula_usuario,:fecha_retiro,:fecha_entrega,:estatus)";
        $preparado = $this->bd->prepare($registro);
        $preparado->bindParam(':id_prestamo', $this->id_prestamo);
        $preparado->bindParam(':cedula_persona', $this->cedula_persona); 
        $preparado->bindParam(':codigo_libro', $this->codigo_libro);
        $preparado->bindParam(':cedula_usuario', $this->cedula_usuario);
        $preparado->bindParam(':fecha_retiro', $this->fecha_retiro);
        $preparado->bindParam(':fecha_entrega', $this->fecha_entrega);
        $preparado->bindParam(':estatus', $this->estatus);

        $resul= $preparado->execute();
        if ($resul) {
	            $res = 1;
	        }else{
	            $res = 0;
	    }
	    return $res;   		
	}
	
    //de aqui en adelante falta cambiar parametros

	public function buscar()  {
		$registro="select * from prestamo where id_prestamo='".$this->id_prestamo."'";
	    $preparado = $this->bd->prepare($registro);
		$resul = $preparado->execute();
        $datos=$preparado->fetch(PDO::FETCH_ASSOC);
		if ($datos) {
			$encontro = 1;
			$this->id_prestamo = $datos['id_prestamo'];
			$this->cedula_persona = $datos['cedula_persona'];
			$this->codigo_libro = $datos['codigo_libro'];
			$this->cedula_usuario = $datos['cedula_usuario'];
			$this->fecha_retiro = $datos['fecha_retiro'];
			$this->fecha_entrega = $datos['fecha_entrega'];
			$this->estatus = $datos['estatus'];
		}
		else {
			$encontro = 0;
		}
		return $encontro;
	} // fin de buscar
    
	public function modificar()  {
        $registro = "UPDATE prestamo SEt cedula_persona='".$this->cedula_persona."', codigo_libro='".$this->codigo_libro."', cedula_usuario='".$this->cedula_usuario."', fecha_retiro='".$this->fecha_retiro."', fecha_entrega ='".$this->fecha_entrega."', estatus='".$this->estatus."' where id_prestamo='".$this->id_prestamo."'";  
        $preparado = $this->bd->prepare($registro);
		$preparado->bindParam(':id_prestamo', $this->id_prestamo);
        $preparado->bindParam(':cedula_persona', $this->cedula_persona); 
        $preparado->bindParam(':codigo_libro', $this->codigo_libro);
        $preparado->bindParam(':cedula_usuario', $this->cedula_usuario);
        $preparado->bindParam(':fecha_retiro', $this->fecha_retiro);
		$preparado->bindParam(':fecha_entrega', $this->fecha_entrega);
		$preparado->bindParam(':estatus', $this->estatus);
        $resul = $preparado->execute();
		return $resul; 	
	} // fin de modificar
    
	public function eliminar() 	{
		$registro = "DELETE FROM prestamo where id_prestamo='".$this->id_prestamo."'";
		$preparado = $this->bd->prepare($registro);
		$resul = $preparado->execute();
		return $resul;
	} // fin de eliminar

}// fin de clase Autor
?>
   
