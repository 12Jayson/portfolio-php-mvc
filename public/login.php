<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Login - Admin Portfolio</title>
</head>
<body class="bg-dark"> <div class="login-wrapper">
        <form action="process_login.php" method="POST" class="form-card">
            <h2>Acceso Administrativo</h2>
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-primary">Entrar al Panel</button>
        </form>
    </div>
</body>
</html>