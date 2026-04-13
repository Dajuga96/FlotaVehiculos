<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1 class="text-center">Registro de Usuario</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($exito)): ?>
        <div class="alert alert-success"><?= $exito ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <form method="POST" action="index.php?accion=registro">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="tu@email.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Contraseña" required>
                </div>
                <div class="form-group">
                    <label for="confirmar_password">Confirmar Contraseña</label>
                    <input type="password" name="confirmar_password" id="confirmar_password" class="form-control" placeholder="Repite la contraseña" required>
                </div>
                <button type="submit" class="btn btn-success btn-block">Registrarse</button>
            </form>
            <br>
            <p class="text-center">¿Ya tienes cuenta? <a href="index.php?accion=login">Inicia sesión</a></p>
            <p class="text-center"><a href="index.php?accion=listar">← Volver a la flota</a></p>
        </div>
    </div>
</div>
</body>
</html>
