<?php
function cabezera(){
    echo "
    <header style='background-color: #346188; padding: 10px 50px; display: flex; justify-content: space-between; align-items: center; color: white; position: relative; z-index: 1000;'>
        
        <a href='../login/inicio.php' style='text-decoration: none !important; background: transparent !important; border: none !important; padding: 0 !important; margin: 0 !important;'>
            <h1 style='color: white !important; margin: 0; font-size: 24px; background: none !important; border: none !important;'>BIBLIOTECA</h1>
        </a>

        <div style='position: relative;'>
            <span id='btnUsuario' onclick='toggleMenu()' style='cursor: pointer; font-weight: bold; padding: 10px; user-select: none;'>
                " . ($_SESSION['nombre_usuario'] ?? 'Usuario') . " ▼
            </span>

            <div id='menuDesplegable' style='display: none; position: absolute; right: 0; top: 40px; background-color: white; min-width: 160px; box-shadow: 0px 8px 16px rgba(0,0,0,0.2); border-radius: 5px; overflow: hidden; z-index: 2000;'>
                <a href='../perfil.php' style='display: block; padding: 12px 16px; color: #333; text-decoration: none; background: white;'>Mi Perfil</a>
                <hr style='margin: 0; border: 0; border-top: 1px solid #eee;'>
                <a href='../index.html' style='display: block; padding: 12px 16px; color: #e74c3c; text-decoration: none; background: white; font-weight: bold;'>Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <script>
    function toggleMenu() {
        var x = document.getElementById('menuDesplegable');
        if (x.style.display === 'none') {
            x.style.display = 'block';
        } else {
            x.style.display = 'none';
        }
    }

    // Cerrar si hacen clic fuera del nombre
    window.onclick = function(event) {
        if (!event.target.matches('#btnUsuario')) {
            var m = document.getElementById('menuDesplegable');
            if (m) m.style.display = 'none';
        }
    }
    </script>
    ";
}
?>