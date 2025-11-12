<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: dashboard.php');
    exit;
}

require_once './db_connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT idusuarios AS id, username, password_hash, full_name, profile_photo FROM users WHERE username = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        $param_username = (string)$username;
        mysqli_stmt_bind_param($stmt, "s", $param_username);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                $db_id = 0;
                $db_username = '';
                $password_hash = '';
                $db_full_name = '';
                $db_profile_photo = '';
                mysqli_stmt_bind_result($stmt, $db_id, $db_username, $password_hash, $db_full_name, $db_profile_photo);

                if (mysqli_stmt_fetch($stmt)) {
                    if (password_verify($password, $password_hash)) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $db_username;
                        $_SESSION['id'] = $db_id;
                        $_SESSION['full_name'] = $db_full_name;
                        $_SESSION['profile_photo'] = $db_profile_photo;
                        header('Location: dashboard.php');
                        exit;
                    } else {
                        $error = "Usuario o contraseña incorrectos.";
                    }
                }
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
        } else {
            $error = "Algo salió mal. Por favor, inténtalo de nuevo más tarde.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Raices y Futuro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container login-container">
        <div class="card p-4 shadow-lg" style="max-width: 400px; width: 100%;">
            <div class="card-body text-center">
                <a href="index.php" class="btn btn-link float-start mb-3"><i class="fas fa-arrow-left fa-2x"></i></a>
                <i class="fas fa-user-circle fa-4x text-primary mb-3"></i>
                <h1 class="h3 fw-bold mb-4 text-primary">Iniciar Sesión</h1>

                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="./login.php" method="POST">

                    <div class="mb-3 text-start">
                        <label for="username" class="form-label fw-bold">Usuario</label>
                        <input type="text" class="form-control" id="username" name="username" required placeholder="Ingresa tu usuario">
                    </div>

                    <div class="mb-4 text-start">
                        <label for="password" class="form-label fw-bold">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Ingresa tu contraseña">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
                    </button>

                </form>

                <hr>
                <a href="./register.php" class="btn btn-outline-success w-100">¿No tienes cuenta? Regístrate aquí</a>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>