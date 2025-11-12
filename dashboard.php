<?php
session_start();

// Verifica si el usuario NO ha iniciado sesión. Si no hay sesión, lo redirige al login.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
$display_name = $_SESSION['full_name'] ?? $username;
$profile_photo = $_SESSION['profile_photo'] ?? 'img/default-avatar.png';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área de Reporte - Raices y Futuro</title>
    <link rel="icon" href="./img/favicon.png" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJ8yI0Iz3iT88pG63W7tW5Lw0zX8U71t4j3Z45tWk6s0vP2p8f2d6R0jF3w2G3z4g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="index.php">
                    <img src="./img/rais.png" alt="Raices y Futuro Logo" height="50" class="me-2">
                    <div class="d-flex flex-column lh-sm">
                        <h2 class="h5 mb-0 text-primary">Raices y Futuro</h2>
                        <small class="text-muted text-uppercase fw-bold">Área de Reporte</small>
                    </div>
                </a>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav d-flex align-items-center">
                        <li class="nav-item me-3 d-none d-lg-block">
                            <span class="navbar-text"><?php echo htmlspecialchars($display_name); ?></span>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle p-0" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" height="42" width="42" class="rounded-circle border" style="object-fit:cover;">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item" href="settings.php"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5 mt-5">
        <div class="container">
            <div class="p-5 text-center bg-white rounded-3 shadow-lg border-bottom border-success border-5">
                <h1 class="display-4 fw-bold text-success mb-3">Panel de información, <?php echo htmlspecialchars($display_name); ?></h1>
                <p class="lead">Desde aquí puedes contribuir a nuestra misión informando sobre casos urgentes.</p>
                <div class="mt-4">
                    <a href="reports.php" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-location-arrow me-2"></i> Informar Habitante de Calle
                    </a>

                    <a href="index.php" class="btn btn-outline-primary mt-3">Volver al Inicio Público</a>
                </div>
            </div>
        </div>
        
    </main>

    <footer class="bg-dark text-white pt-4 pb-2 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 text-center text-md-start mb-3">
                    <img class="footer-logo mb-2" src="./img/rais.png" alt="Raices y Futuro" height="70">
                </div>
                <div class="col-md-8">
                    <h3 class="h5 text-warning">Raices y Futuro</h3>
                    <p class="mb-1">Atención integral a habitantes de calle — Quibdó</p>
                    <p class="mb-1">Dirección: Calle 31 Quibdó</p>
                    <p class="mb-1">Email: **contacto@raicesyfuturo.org** | Tel: **+57 322 668 0768**</p>
                </div>
            </div>
            <hr class="my-2 bg-secondary">
            <div class="footer-rights text-center pt-2">
                <p class="small mb-0">© <span id="year">2024</span> Raices y Futuro. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>

</html>