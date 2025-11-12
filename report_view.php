<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
$display_name = $_SESSION['full_name'] ?? ($_SESSION['username'] ?? '');
$profile_photo = $_SESSION['profile_photo'] ?? 'img/default-avatar.png';

$sql = "SELECT r.*, u.username FROM reports r LEFT JOIN users u ON r.reporter_id = u.idusuarios ORDER BY r.report_date DESC";
$result = mysqli_query($link, $sql);
if ($result === false) {
    $query_error = mysqli_error($link);
    $reports = [];
} else {
    $reports = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    $query_error = '';
}

mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes Enviados</title>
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
                        <small class="text-muted text-uppercase fw-bold">Reportes de la Comunidad</small>
                    </div>
                </a>
                <div class="d-flex">
                    <a class="nav-link btn btn-info mx-1 my-1" href="./dashboard.php">
                        <i class="fas fa-home"></i> Area de Reporte
                    </a>
                    <a class="nav-link btn btn-primary mx-1 my-1" href="./reports.php">
                        <i class="fas fa-plus"></i> Nuevo Reporte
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
        <div class="container-fluid">
            <h1 class="mb-4 text-primary text-center">📋 Reportes de Habitantes de Calle</h1>

            <?php if (empty($reports)): ?>
                <div class="alert alert-info text-center">No hay reportes de habitantes de calle registrados aún.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover shadow-sm">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Fecha</th>
                                <th>Habitante</th>
                                <th>Ubicación</th>
                                <th>Imagen</th>
                                <th>Observaciones</th>
                                <th>Reportado por</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reports as $report): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($report['report_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($report['homeless_name'] ?: 'N/E'); ?></td>
                                    <td><span class="badge bg-danger"><?php echo htmlspecialchars($report['location']); ?></span></td>
                                    <td>
                                        <?php if ($report['image_path']): ?>
                                            <a href="<?php echo htmlspecialchars($report['image_path']); ?>" target="_blank" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye me-1"></i> Ver Foto
                                            </a>
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo nl2br(htmlspecialchars($report['message'])); ?></td>
                                    <td><?php echo htmlspecialchars($report['username']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>