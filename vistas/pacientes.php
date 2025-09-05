<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pacientes - SPEC</title>
    <link rel="stylesheet" href="../estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include '../componentes/sidebar.php'; ?>

    <div class="main-content">
        <header class="header">
            <div class="user-info">
                <span>Dr. Silvestre</span>
                <a href="login.php" class="logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
            </div>
        </header>
        <section class="dashboard pacientes-page">
            <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                <h2 style="color:#e6c15b; margin:0;">Lista de Pacientes</h2>
                <div class="header-actions" style="display:flex; gap:10px;">
                    <button type="button" class="btn-export" style="background:#28a745; color:white; padding:8px 16px; border:none; border-radius:4px; cursor:pointer;">
                        <i class="fas fa-file-excel"></i> Exportar Excel
                    </button>
                    <button type="button" class="btn-update" style="background:#17a2b8; color:white; padding:8px 16px; border:none; border-radius:4px; cursor:pointer;">
                        <i class="fas fa-sync"></i> Actualizar
                    </button>
                </div>
            </div>

            <div class="controls-row" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                <div class="show-entries" style="display:flex; align-items:center; gap:8px;">
                    <span style="color:#666;">Mostrar</span>
                    <select style="padding:4px 8px; border:1px solid #ddd; border-radius:4px;">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                        <option>100</option>
                    </select>
                    <span style="color:#666;">registros</span>
                </div>
                <form method="get" style="display:flex; align-items:center;">
                    <span style="color:#666; margin-right:8px;">Buscar:</span>
                    <input type="text" name="buscar" placeholder="" class="search-input" style="padding:6px 10px; border:1px solid #ddd; border-radius:4px; width:200px;">
                </form>
            </div>

            <div class="card info-box" style="max-width:1400px; margin-bottom:32px; overflow-x:auto; padding:0;">
                <?php include '../controladores/clistarPacientes.php'; ?>
            </div>

            <div class="pagination-info" style="display:flex; justify-content:space-between; align-items:center; margin-top:16px;">
                <span style="color:#666;">Mostrando registros del 1 al 5 de un total de 5 registros</span>
                <div class="pagination" style="display:flex; gap:4px;">
                    <button style="padding:6px 12px; border:1px solid #ddd; background:#f8f9fa; border-radius:4px;">< Anterior</button>
                    <button style="padding:6px 12px; border:1px solid #ddd; background:#e6c15b; color:white; border-radius:4px;">1</button>
                    <button style="padding:6px 12px; border:1px solid #ddd; background:#f8f9fa; border-radius:4px;">Siguiente ></button>
                </div>
            </div>
        </section>
        <footer class="footer">
            <span>Centro Médico Dr. Silvestre - Rioja &copy; 2025</span>
        </footer>
    </div>
</body>
</html>