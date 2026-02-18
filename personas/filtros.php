<?php 
require_once('../conexion.php'); 
 
 
function filtrar(){ 
    $sql = "SELECT * FROM persona INNER JOIN tipo_persona ON tipo_persona.id_tipo_persona = persona.id_tipo_persona WHERE"; 


    
    if(isset($_POST['cedula_persona'])){ 

        $sql .= "cedula_persona = %".$_GET['cedula_persona']."%"; 
        if(isset($_GET['nombre_persona']) || isset($_GET['apellido_persona']) || isset($_GET['telefono']) || isset($_GET['correo_persona']) || isset($_GET['id_tipo_persona'])){
            $sql .= "AND"; 
        }
    }
     
    if(isset($_POST['nombre_persona'])){ 
        $sql .= "nombre_persona = %".$_GET['nombre_persona']."%";
        if(isset($_GET['apellido_persona']) || isset($_GET['telefono']) || isset($_GET['correo_persona']) || isset($_GET['id_tipo_persona'])){
            $sql .= "AND"; 
        }
    } 
    if(isset($_POST['apellido_persona'])){ 
        $sql .= "apellido_persona = %".$_GET['apellido_persona']."%"; 
        if(isset($_GET['telefono']) || isset($_GET['correo_persona']) || isset($_GET['id_tipo_persona'])){
            $sql .= "AND"; 
        }
    } 
 
    if(isset($_POST['telefono'])){ 
        $sql .= "telefono = %".$_GET['telefono']."%"; 
        if(isset($_GET['correo_persona']) || isset($_GET['id_tipo_persona'])){
            $sql .= "AND"; 
        }
    } 
 
    if(isset($_POST['correo_persona'])){ 
        $sql .= "correo_persona = %".$_GET['correo_persona']."%";
        if(isset($_GET['id_tipo_persona'])){
            $sql .= "AND"; 
        }
    } 
 
    if(isset($_POST['id_tipo_persona'])){ 

        $sql .= "id_tipo_persona = %".$_GET['id_tipo_persona']."%"; 
    }

 
    return $sql; 
} 
  
 
?> 
 
<?php 
 
function vista_filtro(){ 
"<div class='dropdown'> 
    <div class='dropdown-content'> 
        <div class='filtro' > 
            <form name='filtro_persona'action= '' method='GET'> 
                <label for='cedula'>Cedula</label> 
                <input type='text' name='cedula_persona'> 
 
                <label for='nombre'>Nombre</label> 
                <input type='text' name='nombre_persona'> 
 
                <label for='apellido'>Apellido</label> 
                <input type='text' name='apellido'> 
 
                <label for='telefono'>telefono</label> 
                <input type='text' name='telefono'> 
 
                <label for='correo'>correo</label> 
                <input type='text' name='correo'> 
 
                <label for='id_tipo_persona'>categoria</label> 
                <input type='text' name='id_tipo_persona'> 
 
                <input type='submit' value='Aplicar'> 
            </form> 
        </div> 
 
    </div> 
</div>";
}
     
?>