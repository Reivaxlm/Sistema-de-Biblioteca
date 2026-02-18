<?php

require_once("../conexion.php"); 
class persona{

    private $cedula_persona;
    private $nombre_persona;
    private $apellido_persona;
    private $telefono;
    private $correo_persona;
    private $id_tipo_persona;
    private $bd;

	 public function __construct() 	 {
		$this->bd = $this->bd->Conex();
	 }
	 
	 
	public function get_cedula_persona(){
		return $this->cedula_persona;
	}
	
	public function set_cedula_persona($cedula_persona) {
		$this->cedula_persona=$cedula_persona;	
	}

	public function getnombre_persona(){
		return $this->nombre_persona;
	}
	
	public function setnombre_persona($nombre_persona) {
		$this->nombre_persona=$nombre_persona;
	}

	public function get_apellido_persona() 	{
		return $this->apellido_persona;
	}
	
	function set_apellido_persona($apellido_persona) {
		$this->apellido_persona=$apellido_persona;
	}
	
    public function get_telefono() {
		return $this->telefono;
	}
	
	function set_telefono($telefono) 	{
		$this->telefono=$telefono;
	}

    public function get_correo_persona() {
		return $this->correo_persona;
	}
	
	function set_correo_persona($correo_persona) {
		$this->correo_persona=$correo_persona;
	}
    public function get_id_tipo_persona() {
		return $this->id_tipo_persona;
	}
	
	function set_id_tipo_persona($id_tipo_persona) {
		$this->id_tipo_persona=$id_tipo_persona;
	}

	public function incluir() {
		$registro = "INSERT INTO persona (cedula_persona,nombre_persona,apellido_persona,telefono,correo_persona,id_tipo_persona) VALUES (:cedula_persona,:nombre_persona,:apellido_persona,:telefono,:correo_persona,:id_tipo_persona)";
        $preparado = $this->bd->prepare($registro);
        $preparado->bindParam(':cedula_persona', $this->cedula_persona);
        $preparado->bindParam(':nombre_persona', $this->nombre_persona); 
        $preparado->bindParam(':apellido_persona', $this->apellido_persona);
        $preparado->bindParam(':telefono', $this->telefono);
        $preparado->bindParam(':correo_persona', $this->correo_persona);
        $preparado->bindParam(':id_tipo_persona', $this->id_tipo_persona);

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
		$registro="select * from persona where cedula_persona='".$this->cedula_persona."'";
	    $preparado = $this->bd->prepare($registro);
		$resul = $preparado->execute();
        $datos=$preparado->fetch(PDO::FETCH_ASSOC);
		if ($datos) {
			$encontro = 1;
			$this->cedula_persona = $datos['cedula_persona'];
			$this->nombre_persona = $datos['nombre_persona'];
			$this->apellido_persona = $datos['apellido_persona'];
			$this->telefono = $datos['telefono'];
			$this->correo_persona = $datos['correo_persona'];
			$this->id_tipo_persona = $datos['id_tipo_persona'];
		}
		else {
			$encontro = 0;
		}
		return $encontro;
	} // fin de buscar
    
	public function modificar()  {
        $registro = "UPDATE persona SEt nombre_persona='".$this->nombre_persona."', apellido_persona='".$this->apellido_persona."', telefono='".$this->telefono."', correo_persona='".$this->correo_persona."', id_tipo_persona ='".$this->id_tipo_persona."' where cedula_persona='".$this->cedula_persona."'";  
        $preparado = $this->bd->prepare($registro);
		$preparado->bindParam(':cedula_persona', $this->cedula_persona);
        $preparado->bindParam(':nombre_persona', $this->nombre_persona); 
        $preparado->bindParam(':apellido_persona', $this->apellido_persona);
        $preparado->bindParam(':telefono', $this->telefono);
        $preparado->bindParam(':correo_persona', $this->correo_persona);
		$preparado->bindParam(':id_tipo_persona', $this->id_tipo_persona);
        $resul = $preparado->execute();
		return $resul; 	
	} // fin de modificar
    
	public function eliminar() 	{
		$registro = "DELETE FROM persona where cedula_persona='".$this->cedula_persona."'";
		$preparado = $this->bd->prepare($registro);
		$resul = $preparado->execute();
		return $resul;
	} // fin de eliminar

}// fin de clase Autor
?>
   
