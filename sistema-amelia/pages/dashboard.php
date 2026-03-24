<?php

require_once '../includes/verificar_sesion.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control Sistema Amelia</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<header class="top-bar">
    <div class="tb-left">
        <button class="menu-toggle" id="menuToggle" title="Menú">☰</button>
        <span class="tb-title">Panel de Control</span>
    </div>

    <div class="tb-right">
        <div class="user-dropdown-wrap">
            <div class="user-btn" id="userBtn">
               
                <div class="user-avatar"><?= strtoupper(mb_substr($sesion_nombre, 0, 1)) ?></div>
                <span class="user-name-tb"><?= $sesion_nombre ?></span>
                <span style="color:var(--texto-gris); font-size:11px;">▼</span>
            </div>

            <div class="dropdown-menu" id="dropdownMenu">
                <a href="#" class="dropdown-item"> &nbsp;Perfil</a>
                <a href="../includes/logout.php" class="dropdown-item danger">⏻ &nbsp;Cerrar Sesión</a>
            </div>
        </div>
    </div>
</header>

<div class="layout">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-badge">A</div>
            <span class="logo-name">Sistema Amelia</span>
        </div>

        <nav>
            <ul>
                <li class="active">⚙ &nbsp;Dashboard</li>
                <li>&nbsp;Mis Proyectos</li>

                <div class="nav-section">Ajustes</div>
                <li>&nbsp;Perfil</li>

                <div class="nav-section">Etiquetas</div>
                <li><span class="dot red"></span> &nbsp;Reportes</li>
                <li><span class="dot yellow"></span> &nbsp;Pendientes</li>
                <li><span class="dot blue"></span> &nbsp;Avisos</li>
            </ul>
        </nav>
    </aside>

    <main class="content">
        <div class="content-header">
            <h2>Bienvenido, <?= $sesion_nombre ?> </h2>
            <p>Esto es tu escritorio principal. Desde aquí puedes gestionar todo el sistema.</p>
            <hr class="divider">
        </div>

        <div class="admin-panel">

    <div class="panel-header">
        <h2>Panel de Participantes</h2>
    </div>

    <!-- Caja de sesión -->
    <div class="info-card">
        <div class="info-icon">🔐</div>
        
        <div class="info-content">
            <p>
                Has iniciado sesión como 
                <span class="user-tag"><?= $sesion_email ?></span>.
            </p>

            <p>
                Tu sesión está activa y protegida del lado del servidor con 
                <strong>PHP Sessions</strong>.
            </p>

            <p>
                Los datos ya no se guardan en 
                <strong>LocalStorage</strong>, sino en 
                <strong>MySQL</strong>.
            </p>
        </div>
    </div>

    <!-- Tabla de nombres -->
    <div class="panel-body">

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Matrícula</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Luis Alberto Margarin Rodríguez</td>
                    <td>100076383</td>
                </tr>

                <tr>
                    <td>Jan Michael Pérez Feliz</td>
                    <td>100059326</td>
                </tr>

                <tr>
                    <td>Esmerlyn Melo</td>
                    <td>100069411</td>
                </tr>

                <tr>
                    <td>Luis Fernando Ortiz Rosario</td>
                    <td>10025201</td>
                </tr>

                <tr>
                    <td>Marcos Jeffry Rodríguez Castillo</td>
                    <td>100059181</td>
                </tr>

                <tr>
                    <td>Olirys Suarez Cruz</td>
                    <td>100056027</td>
                </tr>

                <tr>
                    <td>Yudileiny De Peña González</td>
                    <td>100055729</td>
                </tr>
            </tbody>
        </table>
        <p class="descripcion-academica">
            Este grupo académico pertenece a la asignatura <strong>Desarrollo de Aplicaciones Web</strong>, impartida en la sección <strong>ISW306-1448</strong>, grupo <strong>02</strong>, bajo la orientación del facilitador <strong>Maikel Aparicio Reytor</strong>, dentro de la Escuela de Ingeniería y Tecnología/Agrimensura.
        </p>
    </div>

</div>
    </main>

</div>

<script>
    // Toggle sidebar en móvil
    document.getElementById('menuToggle').addEventListener('click', () => {
        const sb = document.getElementById('sidebar');
        sb.style.display = sb.style.display === 'flex' ? 'none' : 'flex';
    });

    // Toggle dropdown de usuario
    const userBtn       = document.getElementById('userBtn');
    const dropdownMenu  = document.getElementById('dropdownMenu');

    userBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdownMenu.classList.toggle('open');
    });

    window.addEventListener('click', () => dropdownMenu.classList.remove('open'));
</script>

</body>
</html>
