<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Flota de Vehículos</title>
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

    <h1 class="text-center">Gestión de Flota</h1>

    <nav class="btn-group" style="margin-bottom:15px">
        <a href="index.php?accion=listar" class="btn btn-default">Todos</a>
        <a href="index.php?accion=listar&tipo=Coche" class="btn btn-primary">Coches</a>
        <a href="index.php?accion=listar&tipo=Motocicleta" class="btn btn-warning">Motocicletas</a>
    </nav>

    <a href="index.php?accion=crear" class="btn btn-success" style="margin-bottom:15px">+ Añadir Vehículo</a>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Matrícula</th>
                <th>Precio/Día</th>
                <th>Específico</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($vehiculos as $vehiculo): ?>
        <tr>
            <td><?= $vehiculo->getId() ?></td>
            <td><?= get_class($vehiculo) ?></td>
            <td><?= $vehiculo->getMarca() ?></td>
            <td><?= $vehiculo->getModelo() ?></td>
            <td><?= $vehiculo->getMatricula() ?></td>
            <td><?= $vehiculo->getPrecioDia() ?>€</td>
            <td>
                <?php if ($vehiculo instanceof Coche): ?>
                    <?= $vehiculo->getNumPuertas() ?> puertas, <?= $vehiculo->getTipoCombustible() ?>
                <?php elseif ($vehiculo instanceof Motocicleta): ?>
                    <?= $vehiculo->getCilindrada() ?>cc, casco: <?= $vehiculo->isIncluyeCasco() ? 'Sí' : 'No' ?>
                <?php endif; ?>
            </td>
            <td>
                <a href="index.php?accion=editar&id=<?= $vehiculo->getId() ?>" class="btn btn-xs btn-info">Editar</a>
                <a href="index.php?accion=eliminar&id=<?= $vehiculo->getId() ?>" class="btn btn-xs btn-danger" onclick="return confirm('¿Seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>