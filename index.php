<?php
session_start();
$logged = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
$display_name = $_SESSION['full_name'] ?? ($_SESSION['username'] ?? '');
$profile_photo = $_SESSION['profile_photo'] ?? 'img/default-avatar.png';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raices y Futuro - Atención integral a habitantes de calle</title>
    <link rel="icon" href="./img/favicon.png" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJ8yI0Iz3iT88pG63W7tW5Lw0zX8U71t4j3Z45tWk6s0vP2p8f2d6R0jF3w2G3z4g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="./index.php">
                    <img src="./img/rais.png" alt="Raices y Futuro Logo" height="50" class="me-2">
                    <div class="d-flex flex-column lh-sm">
                        <h2 class="h5 mb-0 text-primary">Raices y Futuro</h2>
                        <small class="text-muted text-uppercase fw-bold">Atención integral a habitantes de calle</small>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary mx-1 my-1" aria-current="page"
                                href="./index.php">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-primary mx-1 my-1" href="./nosotros.php">Nosotros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-primary mx-1 my-1" href="./servicios.php">Servicios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-primary mx-1 my-1" href="./contacto.php">Contacto</a>
                        </li>
<?php if ($logged): ?>
                        <li class="nav-item d-flex align-items-center">
                            <span class="me-2 d-none d-lg-block"><?php echo htmlspecialchars($display_name); ?></span>
                            <div class="dropdown d-flex align-items-center">
                                <a href="dashboard.php" class="d-inline-block me-2">
                                    <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" height="40" width="40" class="rounded-circle border" style="object-fit:cover;">
                                </a>
                                <button class="btn btn-sm btn-link p-0" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Abrir menú de usuario">
                                    <i class="fas fa-caret-down"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                    <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-home me-2"></i>Área de Reporte</a></li>
                                    <li><a class="dropdown-item" href="settings.php"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión</a></li>
                                </ul>
                            </div>
                        </li>
<?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary mx-1 my-1" href="login.php">
                                <i class="fas fa-lock me-2"></i> Acceso
                            </a>
                        </li>
<?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>

        <div class="hero-section position-relative">
            <img src="./img/quibdo.jpeg" alt="Quibdó" class="img-fluid w-100 hero-img">
            <div
                class="texto-superpuesto position-absolute top-50 start-50 translate-middle text-center p-3 text-white rounded">
                <h2 class="display-5 fw-bold mb-0">Por un Quibdó con mejor oportunidad para todos</h2>
            </div>
        </div>

        <div class="container my-5">
            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <h3 class="mb-3 text-primary">Nuestras Acciones</h3>
                    <div class="ratio ratio-16x9 shadow-lg rounded">
                        <video src="./video/ayudas.mp4" controls loop class="w-100"></video>
                    </div>
                </div>
                <div class="col-md-6">
                    <h3 class="mb-3 text-primary">Inspiración</h3>
                    <div class="audio bg-light p-3 border rounded shadow-sm">
                        <p class="mb-2">Escucha la Canción para un Niño en la Calle:</p>
                        <audio
                            src="./audio/Mercedes Sosa - Canción para un Niño en la Calle (Official Video) ft. René Pérez - MercedesSosaVEVO.mp3"
                            controls loop class="w-100"></audio>
                    </div>
                </div>
            </div>

            <div class="row g-4 text-center mb-5">

                <div class="col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-secondary text-white card-que">
                        <div class="card-body">
                            <h1 class="card-title display-4">¿Qué?</h1>
                            <p class="card-text lead">Brinda **atención integral** a los habitantes de calle.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-primary text-white card-paraque">
                        <div class="card-body">
                            <h1 class="card-title display-4">¿Para Qué?</h1>
                            <p class="card-text">Para construir una **red de apoyo** que brinde asistencia integral:
                                alimentación, refugio temporal, atención médica, capacitación laboral y reintegración
                                social.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-info text-white card-porque">
                        <div class="card-body">
                            <h1 class="card-title display-4">¿Por Qué?</h1>
                            <p class="card-text">Porque cada persona merece **dignidad y oportunidades**. En Quibdó,
                                muchos hermanos viven en situación de vulnerabilidad.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center my-5">
                <h1 class="display-6 fw-bold text-primary border-bottom border-2 pb-2 d-inline-block">Componentes del
                    Proyecto</h1>
            </div> 

            <div class="row g-4 text-center mb-5">    
                <div class="col-md-3">
                    <div class="p-4 border rounded bg-light shadow-sm h-100">
                        <i class="fas fa-search fa-3x text-success mb-3"></i>
                        <h2 class="h4 text-dark">Identificación y Caracterización</h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-4 border rounded bg-light shadow-sm h-100">
                        <i class="fas fa-hand-holding-heart fa-3x text-success mb-3"></i>
                        <h2 class="h4 text-dark">Atención Básica</h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-4 border rounded bg-light shadow-sm h-100">
                        <i class="fas fa-heartbeat fa-3x text-success mb-3"></i>
                        <h2 class="h4 text-dark">Salud</h2>
                    </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>

</html>