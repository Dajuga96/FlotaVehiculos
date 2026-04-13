<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Vehículo</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <div class="pull-right" style="margin-top:15px">
        <?php if (isset($_SESSION['usuario_email'])): ?>
            <span class="label label-info"><?= $_SESSION['usuario_email'] ?></span>
            <a href="index.php?accion=logout" class="btn btn-sm btn-danger">Cerrar Sesión</a>
        <?php else: ?>
            <a href="index.php?accion=login" class="btn btn-sm btn-primary">Iniciar Sesión</a>
            <a href="index.php?accion=registro" class="btn btn-sm btn-success">Registrarse</a>
        <?php endif; ?>
    </div>

    <h1>Editar Vehículo</h1>
    <a href="index.php?accion=listar" class="btn btn-default">← Volver</a>
    <br><br>

    <?php $tipo = get_class($vehiculo); ?>

    <form method="POST" action="index.php?accion=editar&id=<?= $vehiculo->getId() ?>">
        <input type="text" name="marca" class="form-control" value="<?= $vehiculo->getMarca() ?>" required>
        <input type="text" name="modelo" class="form-control" value="<?= $vehiculo->getModelo() ?>" required>
        <input type="text" name="matricula" class="form-control" value="<?= $vehiculo->getMatricula() ?>" required>
        <input type="number" name="precioDia" class="form-control" value="<?= $vehiculo->getPrecioDia() ?>" required>

        <?php if ($tipo == 'Coche'): ?>
            <input type="number" name="numPuertas" class="form-control" value="<?= $vehiculo->getNumPuertas() ?>">
            <select name="tipoCombustible" class="form-control">
                <option value="gasolina" <?= $vehiculo->getTipoCombustible() == 'gasolina' ? 'selected' : '' ?>>Gasolina</option>
                <option value="diesel" <?= $vehiculo->getTipoCombustible() == 'diesel' ? 'selected' : '' ?>>Diésel</option>
                <option value="electrico" <?= $vehiculo->getTipoCombustible() == 'electrico' ? 'selected' : '' ?>>Eléctrico</option>
                <option value="hibrido" <?= $vehiculo->getTipoCombustible() == 'hibrido' ? 'selected' : '' ?>>Híbrido</option>
            </select>
        <?php elseif ($tipo == 'Motocicleta'): ?>
            <select name="cilindrada" class="form-control">
                <option value="125" <?= $vehiculo->getCilindrada() == 125 ? 'selected' : '' ?>>125cc</option>
                <option value="250" <?= $vehiculo->getCilindrada() == 250 ? 'selected' : '' ?>>250cc</option>
                <option value="300" <?= $vehiculo->getCilindrada() == 300 ? 'selected' : '' ?>>300cc</option>
                <option value="500" <?= $vehiculo->getCilindrada() == 500 ? 'selected' : '' ?>>500cc</option>
                <option value="600" <?= $vehiculo->getCilindrada() == 600 ? 'selected' : '' ?>>600cc</option>
                <option value="700" <?= $vehiculo->getCilindrada() == 700 ? 'selected' : '' ?>>700cc</option>
                <option value="1000" <?= $vehiculo->getCilindrada() == 1000 ? 'selected' : '' ?>>1000cc</option>
            </select>
            <label>
                <input type="checkbox" name="incluyeCasco" <?= $vehiculo->isIncluyeCasco() ? 'checked' : '' ?>> Incluye casco
            </label>
        <?php endif; ?>

        <br>
        <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </form>
</div>
</body>
</html>