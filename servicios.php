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
    <title>Servicios - Raices y Futuro</title>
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
                <a class="navbar-brand d-flex align-items-center" href="index.php">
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
                            <a class="nav-link btn btn-outline-primary mx-1 my-1" href="./index.php">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-primary mx-1 my-1" href="./nosotros.php">Nosotros</a>
                        </li>
                            <li class="nav-item">
                            <a class="nav-link btn btn-primary mx-1 my-1" aria-current="page"
                                href="./servicios.php">Servicios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-primary mx-1 my-1" href="./contacto.php">Contacto</a>
                        </li>
                        <?php if ($logged): ?>
                            <li class="nav-item">
                                <div class="d-flex align-items-center">
                                    <a href="dashboard.php" class="d-inline-flex align-items-center btn btn-success mx-1 my-1">
                                        <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" class="rounded-circle me-2" style="width: 24px; height: 24px; object-fit: cover;">
                                        <?php echo htmlspecialchars($display_name); ?>
                                    </a>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-link p-0 ms-1" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-caret-down"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                            <li><a class="dropdown-item" href="./settings.php"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item" href="./logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link btn btn-primary mx-1 my-1" href="./login.php">
                                    <i class="fas fa-lock me-2"></i> Acceso
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5">
        <div class="container">

            <section class="mb-5 text-center border-bottom border-primary border-2 pb-3">
                <h1 class="display-3 fw-bold text-success mb-2">NUESTROS SERVICIOS</h1>
                <p class="lead text-muted">Brindamos una atención integral para fomentar la reintegración y dignidad de
                    las personas en situación de calle en Quibdó.</p>
            </section>

            <div class="row g-4 text-center">

                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-success text-white">
                        <div class="card-body">
                            <i class="fas fa-heartbeat fa-4x mb-3"></i>
                            <h2 class="card-title h3 fw-bold">SALUD</h2>
                            <hr class="text-white">
                            <h4 class="card-text h5">Atención Médica integral y kits de primeros auxilios.</h4>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-warning text-dark">
                        <div class="card-body">
                            <i class="fas fa-utensils fa-4x mb-3"></i>
                            <h2 class="card-title h3 fw-bold">ALIMENTACIÓN</h2>
                            <hr class="text-dark">
                            <h4 class="card-text h5">Comedores Comunitarios y entrega de raciones diarias.</h4>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-info text-white">
                        <div class="card-body">
                            <i class="fas fa-home fa-4x mb-3"></i>
                            <h2 class="card-title h3 fw-bold">REFUGIO</h2>
                            <hr class="text-white">
                            <h4 class="card-text h5">Kit de aseo y refugio temporal en albergues.</h4>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-primary text-white">
                        <div class="card-body">
                            <i class="fas fa-graduation-cap fa-4x mb-3"></i>
                            <h2 class="card-title h3 fw-bold">CAPACITACIÓN</h2>
                            <hr class="text-white">
                            <h4 class="card-text h5">Formación laboral básica y atención psicosocial.</h4>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 p-4 shadow-sm border-0 bg-secondary text-white">
                        <div class="card-body">
                            <i class="fas fa-id-card fa-4x mb-3"></i>
                            <h2 class="card-title h3 fw-bold">IDENTIFICACIÓN</h2>
                            <hr class="text-white">
                            <h4 class="card-text h5">Censo oficial, base de datos y acompañamiento en documentación.
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4 d-flex align-items-center">
                    <div
                        class="card h-100 p-4 shadow-lg border-2 border-danger text-center bg-danger bg-opacity-10 w-100">
                        <div class="card-body">
                            <h3 class="h4 text-danger fw-bold mb-3">¿QUIERES AYUDAR?</h3>
                            <p class="mb-3">Tu apoyo es fundamental para sostener estos servicios.</p>
                            <a href="./contacto.php" class="btn btn-danger btn-lg">¡Haz una donación!</a>
                        </div>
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
