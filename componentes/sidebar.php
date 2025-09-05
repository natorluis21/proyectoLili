<aside class="sidebar">
    <div class="logo">
        <img src="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'recursos/icono.png' : '../recursos/icono.png'; ?>" alt="Logo" style="width:38px; margin-right:10px;">
        <span>SPEC</span>
    </div>
    <nav>
        <ul>
            <li><a href="vistas/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="vistas/pacientes.php"><i class="fas fa-user"></i> Pacientes</a></li>
            <li><a href="vistas/evaluaciones.php"><i class="fas fa-notes-medical"></i> Evaluaciones</a></li>
            <li><a href="vistas/prediccion.php"><i class="fas fa-chart-pie"></i> Predicción</a></li>
            <li><a href="vistas/reportes.php"><i class="fas fa-file-alt"></i> Reportes</a></li>
        </ul>
    </nav>
</aside>