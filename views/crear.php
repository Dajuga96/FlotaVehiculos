<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir Vehículo</title>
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

    <h1>Añadir Vehículo</h1>
    <a href="index.php?accion=listar" class="btn btn-default">← Volver</a>
    <br><br>

    <form method="POST" action="index.php?accion=crear">
        <input type="text" name="marca" class="form-control" placeholder="Marca" required>
        <input type="text" name="modelo" class="form-control" placeholder="Modelo" required>
        <input type="text" name="matricula" class="form-control" placeholder="Matrícula" required>
        <input type="number" name="precioDia" class="form-control" placeholder="Precio por día" required>
        <select name="tipoVehiculo" class="form-control" onchange="mostrarCampos(this.value)">
            <option value="">Selecciona tipo</option>
            <option value="Coche">Coche</option>
            <option value="Motocicleta">Motocicleta</option>
        </select>

        <div id="campos-coche" style="display:none">
            <input type="number" name="numPuertas" class="form-control" placeholder="Nº Puertas">
            <select name="tipoCombustible" class="form-control">
                <option value="gasolina">Gasolina</option>
                <option value="diesel">Diésel</option>
                <option value="electrico">Eléctrico</option>
                <option value="hibrido">Híbrido</option>
            </select>
        </div>

        <div id="campos-moto" style="display:none">
            <select name="cilindrada" class="form-control">
                <option value="125">125cc</option>
                <option value="250">250cc</option>
                <option value="300">300cc</option>
                <option value="500">500cc</option>
                <option value="600">600cc</option>
                <option value="700">700cc</option>
                <option value="1000">1000cc</option>
            </select>
            <label><input type="checkbox" name="incluyeCasco"> Incluye casco</label>
        </div>

        <br>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

<script>
    function mostrarCampos(tipo) {
        document.getElementById('campos-coche').style.display = 'none';
        document.getElementById('campos-moto').style.display = 'none';
        if (tipo === 'Coche') document.getElementById('campos-coche').style.display = 'block';
        if (tipo === 'Motocicleta') document.getElementById('campos-moto').style.display = 'block';
    }
</script>
</body>
</html>