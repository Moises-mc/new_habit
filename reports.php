<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';
$reporter_id = $_SESSION['id'] ?? null;

$display_name = $_SESSION['full_name'] ?? ($_SESSION['username'] ?? '');
$profile_photo = $_SESSION['profile_photo'] ?? 'img/default-avatar.png';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $homeless_name = trim($_POST['homeless_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $user_message = trim($_POST['message'] ?? '');
    $image_path = NULL; 

    if (empty($location) || empty($user_message)) {
        $error = "La ubicación y el mensaje son obligatorios.";
    } else {

        if (isset($_FILES['report_image']) && $_FILES['report_image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = mime_content_type($_FILES['report_image']['tmp_name']);

            if (in_array($file_type, $allowed_types) && $_FILES['report_image']['size'] < 5000000) { 
                $filename = uniqid() . '_' . basename($_FILES['report_image']['name']);
                $target_file = 'uploads/' . $filename;

                if (move_uploaded_file($_FILES['report_image']['tmp_name'], $target_file)) {
                    $image_path = $target_file;
                } else {
                    $error = "❌ Error al subir el archivo. Verifique permisos de la carpeta 'uploads'.";
                }
            } else {
                $error = "❌ Formato de archivo no permitido (solo JPG/PNG/GIF) o el archivo es demasiado grande (máx 5MB).";
            }
        }

        if (empty($error)) {
            $sql = "INSERT INTO reports (reporter_id, homeless_name, location, message, image_path, report_date) VALUES (?, ?, ?, ?, ?, NOW())";

            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "issss", $param_reporter_id, $param_name, $param_location, $param_message, $param_image_path);

                $param_reporter_id = $reporter_id;
                $param_name = $homeless_name;
                $param_location = $location;
                $param_message = $user_message;
                $param_image_path = $image_path;

                if (mysqli_stmt_execute($stmt)) {
                    $message = "✅ ¡Reporte enviado con éxito! Gracias por tu colaboración.";
                } else {
                    $error = "❌ Error al guardar el reporte: " . mysqli_error($link);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informar Habitante de Calle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
                        <small class="text-muted text-uppercase fw-bold">Área de Reportes</small>
                    </div>
                </a>
                <div class="d-flex">
                    <a class="nav-link btn btn-info mx-1 my-1" href="./dashboard.php">
                        <i class="fas fa-home"></i> Area de Reportes
                    </a>
                        <a class="nav-link btn btn-success mx-1 my-1" href="./report_view.php">
                            <i class="fas fa-list-ul"></i> Ver Reportes
                        </a>
                        <div class="ms-2 d-flex align-items-center">
                            <span class="me-2 d-none d-lg-block"><?php echo htmlspecialchars($display_name); ?></span>
                            <div class="d-flex align-items-center">
                                <a href="dashboard.php" class="d-inline-block me-2">
                                    <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" height="40" width="40" class="rounded-circle border" style="object-fit:cover;">
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-link p-0" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-caret-down"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                        <li><a class="dropdown-item" href="settings.php"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Salir</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5 mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card p-4 shadow-lg">
                        <div class="card-body">
                            <h1 class="h3 fw-bold mb-4 text-primary text-center">Formulario de Reporte</h1>

                            <?php if ($message): ?>
                                <div class="alert alert-success" role="alert"><?php echo $message; ?></div>
                            <?php endif; ?>
                            <?php if ($error): ?>
                                <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
                            <?php endif; ?>

                            <form action="reports.php" method="POST" enctype="multipart/form-data">

                                <div class="mb-3">
                                    <label for="homeless_name" class="form-label fw-bold">Nombre o Apodo del Habitante (Opcional)</label>
                                    <input type="text" class="form-control" id="homeless_name" name="homeless_name" placeholder="Ej: Juan, El Flaco, etc.">
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label fw-bold">Ubicación Exacta *</label>
                                    <input type="text" class="form-control" id="location" name="location" required placeholder="Ej: Esquina de la Calle 30 con Carrera 5.">
                                </div>

                                <div class="mb-3">
                                    <label for="report_image" class="form-label fw-bold">Adjuntar Imagen (Opcional)</label>
                                    <input class="form-control" type="file" id="report_image" name="report_image" accept="image/jpeg,image/png,image/gif">
                                    <div class="form-text">Máximo 5MB (JPG, PNG, GIF).</div>
                                </div>

                                <div class="mb-4">
                                    <label for="message" class="form-label fw-bold">Mensaje / Observaciones *</label>
                                    <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Describe su estado, si necesita atención médica, o cualquier detalle relevante."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-paper-plane me-2"></i> Enviar Reporte
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php mysqli_close($link); ?>