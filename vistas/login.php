
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - SPEC</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <div class="login-container">
        <img src="../recursos/icono.png" alt="Logo Centro Médico Dr. Silvestre">
        <h2>Iniciar Sesión</h2>
        <form method="post" action="../controladores/UsuarioController.php">
            <div class="form-group">
                <label for="username">Usuario</label>
                <input type="text" id="username" name="username" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <div class="form-group" style="display:flex; align-items:center;">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Recuérdame</label>
            </div>
            <button type="submit" class="btn-primary">Ingresar</button>
        </form>
        <div class="footer-login">
            Centro Médico Dr. Silvestre
        </div>
    </div>
</body>
</html>