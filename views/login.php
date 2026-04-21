<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1 class="text-center">Iniciar Sesión</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <form method="POST" action="index.php?accion=login">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="tu@email.com" required>
                </div>
                <div class="form-group">
                    <label for="pass">Contraseña</label>
                    <input type="password" name="pass" id="pass" class="form-control" placeholder="Contraseña" required>
                </div>
                <div class="checkbox">
                    <label>
                        <input type="checkbox" name="recordar"> Recordarme
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Entrar</button>
            </form>
            <br>
            <p class="text-center">¿No tienes cuenta? <a href="index.php?accion=registro">Regístrate aquí</a></p>
            <p class="text-center"><a href="index.php?accion=listar">← Volver a la flota</a></p>
        </div>
    </div>
</div>
</body>
</html>
