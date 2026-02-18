<?php
function botones()
{
    echo "<link rel='stylesheet' href='../Style_botones.css'>";
    echo '
    <center>
        <div class="dropdown">
            <button class="button_container" onclick="toggleDropdowns(1)">Personas</button>
            <div class="dropdown-content" id="dropdown-1">
                <a href="../personas/persona.php">Ver Listado Personas</a>
                <a href="../personas/agregarPe.php">Agregar Nueva Persona</a>
            </div>
        </div>
        
        <div class="dropdown">
            <button class="button_container" onclick="toggleDropdowns(2)">Libros</button>
            <div class="dropdown-content" id="dropdown-2">
                <a href="../Libro/tabla_libros.php">Ver Listado Libros</a>
                <a href="../Libro/agregar_Libro.php">Agregar Nuevo Libro</a>
                <a href="../Libro/clasificacion.php">Ver Listado de Categorias</a>
                <a href="../Libro/agregar_clasificacion.php">Agregar Nueva Categoria</a>
            </div>
        </div>
        
        <div class="dropdown">
            <button class="button_container" onclick="toggleDropdowns(3)">Prestamos</button>
            <div class="dropdown-content" id="dropdown-3">
                <a href="../prestamo/tabla_prestamo.php">Ver Listado Prestamos</a>
                <a href="../prestamo/agregar_prestamos.php">Agregar Nuevo Prestamo</a>
            </div>
        </div>
        
        <div class="dropdown">
            <button class="button_container" onclick="toggleDropdowns(4)">Autores</button>
            <div class="dropdown-content" id="dropdown-4">
                <a href="../Libro/autor.php">Ver Listado Autores</a>
                <a href="../Libro/agregar_autor.php">Agregar Nuevo Autor</a>
            </div>
        </div>
    </center>
    ';
}
?>

<script>
function toggleDropdowns(dropdownId) {
    var dropdown = document.getElementById("dropdown-" + dropdownId);
    dropdown.classList.toggle("show");
}

// Cerrar los desplegables cuando se hace clic fuera de ellos
window.onclick = function(event) {
    if (!event.target.matches(".button_container")) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var dropdown = dropdowns[i];
            if (dropdown.classList.contains("show")) {
                dropdown.classList.remove("show");
            }
        }
    }
};
</script>