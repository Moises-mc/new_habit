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
    <title>Contacto - Raices y Futuro</title>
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
                            <a class="nav-link btn btn-outline-primary mx-1 my-1" href="./servicios.php">Servicios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary mx-1 my-1" aria-current="page"
                                href="./contacto.php">Contacto</a>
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

            <div class="text-center mb-5 border-bottom border-primary border-2 pb-3">
                <h1 class="display-4 fw-bold text-dark">Contáctanos</h1>
                <p class="lead text-muted">Estamos aquí para responder tus preguntas y recibir tus propuestas de apoyo.
                    ¡Escríbenos!</p>
            </div>

            <section class="row g-5">

                <div class="col-lg-7">
                    <h2 class="h3 fw-bold text-primary mb-4">Envíanos un mensaje</h2>
                    <form action="/submit-form" method="POST" class="needs-validation" novalidate>

                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-bold">NOMBRE COMPLETO*</label>
                            <input type="text" class="form-control" id="nombre" name="nombre_completo" required
                                placeholder="Ej: Juan Pérez">
                            <div class="invalid-feedback">Por favor, ingresa tu nombre completo.</div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">CORREO ELECTRÓNICO*</label>
                            <input type="email" class="form-control" id="email" name="correo_electronico" required
                                placeholder="ejemplo@dominio.com">
                            <div class="invalid-feedback">Por favor, ingresa un correo electrónico válido.</div>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label fw-bold">TELÉFONO*</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" required
                                placeholder="Ej: +57 321 456 7890" pattern="[0-9+ ]{7,}">
                            <div class="invalid-feedback">Por favor, ingresa tu número de teléfono.</div>
                        </div>

                        <div class="mb-3">
                            <label for="asunto" class="form-label fw-bold">ASUNTO*</label>
                            <input type="text" class="form-control" id="asunto" name="asunto" required
                                placeholder="Motivo de tu mensaje">
                            <div class="invalid-feedback">Por favor, ingresa el asunto.</div>
                        </div>

                        <div class="mb-4">
                            <label for="mensaje" class="form-label fw-bold">MENSAJE*</label>
                            <textarea class="form-control" id="mensaje" name="mensaje" rows="5" required
                                placeholder="Escribe tu mensaje aquí..."></textarea>
                            <div class="invalid-feedback">Por favor, ingresa el mensaje.</div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">ENVIAR MENSAJE</button>

                    </form>
                </div>

                <div class="col-lg-5">
                    <div class="p-4 bg-light rounded-3 shadow-sm mb-4">
                        <h2 class="h4 fw-bold text-success mb-3">Información de Contacto</h2>
                        <ul class="list-unstyled">
                            <li class="d-flex align-items-start mb-3">
                                <i class="fas fa-map-marker-alt fa-2x text-primary me-3 mt-1"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Dirección:</h5>
                                    <p class="mb-0">Calle 31, Quibdó, Chocó, Colombia</p>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                                <i class="fas fa-envelope fa-2x text-primary me-3 mt-1"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Email:</h5>
                                    <p class="mb-0"><a href="mailto:contacto@raicesyfuturo.org"
                                            class="text-decoration-none">contacto@raicesyfuturo.org</a></p>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                                <i class="fas fa-phone fa-2x text-primary me-3 mt-1"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Teléfono:</h5>
                                    <p class="mb-0"><a href="tel:+573226680768" class="text-decoration-none">+57 322 668
                                            0768</a></p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="ratio ratio-16x9 shadow-lg rounded">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15873.914972757277!2d-76.66601267605963!3d5.714574972179854!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e47f7247715697d%3A0xf6371c6d860e34c9!2sQuibd%C3%B3%2C%20Choc%C3%B3%2C%20Colombia!5e0!3m2!1sen!2sus!4v1700778900000!5m2!1sen!2sus"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            class="rounded-3 border"></iframe>
                    </div>
                </div>

            </section>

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

        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
</body>

</html>
