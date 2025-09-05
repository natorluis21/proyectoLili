<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SPEC - Sistema de Predicción de Enfermedades Cardíacas</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include 'componentes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="user-info">
                <span>Dr. Silvestre</span>
                <a href="vistas/login.php" class="logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
            </div>
        </header>

        <!-- Dashboard Cards -->
        <section class="dashboard">
            <h2 style="color:#e6c15b; margin-bottom:24px;">Panel Principal</h2>
            <div class="card info-box">
                <i class="fas fa-users"></i>
                <div>
                    <span class="card-title">Pacientes</span>
                    <span class="card-value">0</span>
                </div>
            </div>
            <div class="card info-box">
                <i class="fas fa-notes-medical"></i>
                <div>
                    <span class="card-title">Evaluaciones</span>
                    <span class="card-value">0</span>
                </div>
            </div>
            <div class="card info-box">
                <i class="fas fa-chart-pie"></i>
                <div>
                    <span class="card-title">Predicciones</span>
                    <span class="card-value">0</span>
                </div>
            </div>
        </section>

        <!-- Formulario de Registro de Paciente (Ejemplo) -->
        <section class="form-section">
            <h2>Registrar Paciente</h2>
            <form>
                <div class="form-group">
                    <label for="dni">DNI</label>
                    <input type="text" id="dni" name="dni" maxlength="8" required>
                </div>
                <div class="form-group">
                    <label for="nombres">Nombres</label>
                    <input type="text" id="nombres" name="nombres" required>
                </div>
                <div class="form-group">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" id="apellidos" name="apellidos" required>
                </div>
                <div class="form-group">
                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>
                <div class="form-group">
                    <label for="sexo">Sexo</label>
                    <select id="sexo" name="sexo" required>
                        <option value="">Seleccione</option>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" maxlength="9" required>
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" required>
                </div>
                <button type="submit" class="btn-primary">Registrar</button>
            </form>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <span>Centro Médico Dr. Silvestre - Rioja &copy; 2025</span>
        </footer>
    </div>
</body>
</html>