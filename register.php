<?php
session_start();
require_once 'db_connect.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $document = trim($_POST['document'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($full_name) || empty($document) || empty($phone) || empty($username) || empty($password)) {
        $error = "Todos los campos son obligatorios (nombre completo, documento, teléfono, usuario y contraseña).";
    } elseif (strlen($username) < 4 || strlen($password) < 6) {
        $error = "El usuario debe tener al menos 4 caracteres y la contraseña al menos 6.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password_hash, full_name, document, phone) VALUES (?, ?, ?, ?, ?)";

        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "sssss", $param_username, $param_password_hash, $param_full_name, $param_document, $param_phone);

            $param_username = $username;
            $param_password_hash = $password_hash;
            $param_full_name = $full_name;
            $param_document = $document;
            $param_phone = $phone;

            if(mysqli_stmt_execute($stmt)){
                $message = "¡Registro exitoso! Ya puedes iniciar sesión.";
                $full_name = $document = $phone = $username = '';
            } else {
                if (mysqli_errno($link) == 1062) {
                     $error = "Error al registrar: El nombre de usuario o el documento ya están en uso.";
                } else {
                    $error = "Algo salió mal. Por favor, inténtalo de nuevo más tarde.";
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Raices y Futuro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css"> 
    <style>
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="bg-light">

    <div class="container register-container">
        <div class="card p-4 shadow-lg" style="max-width: 450px; width: 100%;">
            <div class="card-body text-center">
                
                <a href="./index.php" class="btn btn-link float-start mb-3"><i class="fas fa-arrow-left fa-2x"></i></a>
                
                <i class="fas fa-address-card fa-4x text-success mb-3"></i>
                <h1 class="h3 fw-bold mb-4 text-success">Crear Cuenta</h1>
                
                <?php if ($message): ?>
                    <div class="alert alert-success" role="alert"><?php echo $message; ?> <a href="./login.php">Iniciar Sesión</a></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="./register.php" method="POST">

                    <div class="mb-3 text-start">
                        <label for="full_name" class="form-label fw-bold">Nombre completo</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required value="<?php echo htmlspecialchars($full_name ?? ''); ?>" placeholder="Ej: Juan Pérez">
                    </div>

                    <div class="mb-3 text-start">
                        <label for="document" class="form-label fw-bold">Documento (Cédula / ID)</label>
                        <input type="text" class="form-control" id="document" name="document" required value="<?php echo htmlspecialchars($document ?? ''); ?>" placeholder="Ej: 12345678">
                    </div>

                    <div class="mb-3 text-start">
                        <label for="phone" class="form-label fw-bold">Teléfono</label>
                        <input type="text" class="form-control" id="phone" name="phone" required value="<?php echo htmlspecialchars($phone ?? ''); ?>" placeholder="Ej: +57 300 0000000">
                    </div>

                    <div class="mb-3 text-start">
                        <label for="username" class="form-label fw-bold">Usuario (Mín. 4 caracteres)</label>
                        <input type="text" class="form-control" id="username" name="username" required minlength="4" value="<?php echo htmlspecialchars($username ?? ''); ?>" placeholder="Define tu nombre de usuario">
                    </div>

                    <div class="mb-4 text-start">
                        <label for="password" class="form-label fw-bold">Contraseña (Mín. 6 caracteres)</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6" placeholder="Define tu contraseña">
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 mb-3">
                        <i class="fas fa-user-plus me-2"></i> Registrarse
                    </button>

                </form>

                <hr>
                <a href="./login.php" class="text-muted">¿Ya tienes una cuenta?</a>

            </div>
        </div>
    </div> 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>