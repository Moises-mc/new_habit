<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['id'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['change_password'])) {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($current) || empty($new) || empty($confirm)) {
            $error = 'Todos los campos de contraseña son obligatorios.';
        } elseif ($new !== $confirm) {
            $error = 'La nueva contraseña y su confirmación no coinciden.';
        } elseif (strlen($new) < 6) {
            $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
        } else {
            $sql = "SELECT password_hash FROM users WHERE idusuarios = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, 'i', $user_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $hash);
                mysqli_stmt_fetch($stmt);
                mysqli_stmt_close($stmt);

                if (!isset($hash) || !password_verify($current, $hash)) {
                    $error = 'Contraseña actual incorrecta.';
                } else {
                    $new_hash = password_hash($new, PASSWORD_DEFAULT);
                    $sql2 = "UPDATE users SET password_hash = ? WHERE idusuarios = ?";
                    if ($stmt2 = mysqli_prepare($link, $sql2)) {
                        mysqli_stmt_bind_param($stmt2, 'si', $new_hash, $user_id);
                        if (mysqli_stmt_execute($stmt2)) {
                            $message = 'Contraseña actualizada correctamente.';
                        } else {
                            $error = 'Error al actualizar la contraseña.';
                        }
                        mysqli_stmt_close($stmt2);
                    }
                }
            }
        }
    }

    if (isset($_POST['upload_photo']) && isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
        $tmp = $_FILES['profile_photo']['tmp_name'];
        $mime = mime_content_type($tmp);
        $size = $_FILES['profile_photo']['size'];

        if (!array_key_exists($mime, $allowed)) {
            $error = 'Formato no permitido. Usa JPG, PNG o GIF.';
        } elseif ($size > 2 * 1024 * 1024) {
            $error = 'La imagen supera el límite de 2MB.';
        } else {
            $ext = $allowed[$mime];
            $target_dir = 'uploads';
            if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
            $filename = 'profile_' . $user_id . '.' . $ext;
            $target = $target_dir . '/' . $filename;

            if (move_uploaded_file($tmp, $target)) {
                $sql3 = "UPDATE users SET profile_photo = ? WHERE idusuarios = ?";
                if ($stmt3 = mysqli_prepare($link, $sql3)) {
                    mysqli_stmt_bind_param($stmt3, 'si', $target, $user_id);
                    if (mysqli_stmt_execute($stmt3)) {
                        $_SESSION['profile_photo'] = $target;
                        $message = 'Foto de perfil actualizada.';
                    } else {
                        $error = 'No se pudo guardar la ruta en la base de datos.';
                    }
                    mysqli_stmt_close($stmt3);
                }
            } else {
                $error = 'Error al mover la imagen al directorio de uploads.';
            }
        }
    }
}

// Obtener datos actuales
$sql = "SELECT username, full_name, profile_photo FROM users WHERE idusuarios = ? LIMIT 1";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $db_username, $db_full_name, $db_profile_photo);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

$profile_photo = $db_profile_photo ?: 'img/default-avatar.png';
$display_name = (string) ($db_full_name ?: $db_username);

$db_username = (string) ($db_username ?? '');
$db_full_name = (string) ($db_full_name ?? '');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Raices y Futuro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="./index.php">
            <img src="./img/rais.png" alt="Raices y Futuro Logo" height="40" class="me-2">
            <div class="d-flex flex-column lh-sm">
                <h2 class="h6 mb-0 text-primary">Raices y Futuro</h2>
            </div>
        </a>
        <div class="d-flex ms-auto align-items-center">
            <span class="me-3"><?php echo htmlspecialchars($display_name); ?></span>
            <a class="btn btn-outline-secondary" href="dashboard.php">Area de Reporte</a>
            <a class="btn btn-danger ms-2" href="logout.php">Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <a href="dashboard.php">
                    <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" class="rounded-circle mb-3" style="width:140px;height:140px;object-fit:cover;">
                </a>
                <h5><?php echo htmlspecialchars($display_name); ?></h5>
                <p class="text-muted"><?php echo htmlspecialchars($db_username); ?></p>
            </div>
            
            <div class="card p-3 mt-3">
                <form action="settings.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Cambiar foto de perfil</label>
                        <input type="file" name="profile_photo" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" name="upload_photo" class="btn btn-primary w-100">Subir foto</button>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card p-4">
                <h4>Cambiar contraseña</h4>
                <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
                <form action="settings.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Contraseña actual</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar nueva contraseña</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-success">Cambiar contraseña</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>