<?php
// Recibir datos POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'] ?? 'N/A';
    $email = $_POST['email'] ?? 'N/A';
    $edad = $_POST['edad'] ?? 'N/A';
    $fecha = $_POST['fecha'] ?? 'N/A';
    $hora = $_POST['hora'] ?? 'N/A';
    $color = $_POST['color'] ?? '#000000';
    $nivel = $_POST['nivel'] ?? '0';
    $pais = $_POST['pais'] ?? 'No seleccionado';
    $techs = isset($_POST['tech']) ? implode(", ", $_POST['tech']) : 'Ninguna';
    $newsletter = $_POST['newsletter'] ?? 'No';
    $genero = $_POST['genero'] ?? 'No especificado';
    $bio = $_POST['bio'] ?? 'Sin biografía';
    $token = $_POST['token'] ?? 'Sin token';
    
    // Información del archivo
    $nombre_archivo = $_FILES['archivo']['name'] ?? 'No se subió archivo';
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados del Formulario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0"><i class="bi bi-database-check"></i> Datos Recibidos Exitosamente</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Campo</th>
                            <th>Valor</th>
                            <th>Ícono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Nombre</td><td><?= htmlspecialchars($nombre) ?></td><td><i class="bi bi-person text-primary"></i></td></tr>
                        <tr><td>Email</td><td><?= htmlspecialchars($email) ?></td><td><i class="bi bi-envelope text-primary"></i></td></tr>
                        <tr><td>Edad</td><td><?= htmlspecialchars($edad) ?></td><td><i class="bi bi-hash text-primary"></i></td></tr>
                        <tr><td>Fecha</td><td><?= htmlspecialchars($fecha) ?></td><td><i class="bi bi-calendar text-primary"></i></td></tr>
                        <tr><td>Color Preferido</td><td><span class="badge" style="background-color: <?= $color ?>; color: #fff;"><?= $color ?></span></td><td><i class="bi bi-palette"></i></td></tr>
                        <tr><td>Satisfacción</td><td><?= $nivel ?>/10</td><td><i class="bi bi-sliders text-primary"></i></td></tr>
                        <tr><td>País</td><td><?= $pais ?></td><td><i class="bi bi-flag text-primary"></i></td></tr>
                        <tr><td>Tecnologías</td><td><span class="badge bg-info text-dark"><?= $techs ?></span></td><td><i class="bi bi-code-slash text-primary"></i></td></tr>
                        <tr><td>Suscrito</td><td><?= $newsletter ?></td><td><i class="bi bi-mailbox text-primary"></i></td></tr>
                        <tr><td>Biografía</td><td><?= nl2br(htmlspecialchars($bio)) ?></td><td><i class="bi bi-card-text text-primary"></i></td></tr>
                        <tr><td>Archivo</td><td><?= htmlspecialchars($nombre_archivo) ?></td><td><i class="bi bi-file-earmark text-primary"></i></td></tr>
                        <tr class="table-secondary"><td>Token (Hidden)</td><td><code><?= $token ?></code></td><td><i class="bi bi-shield-lock"></i></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver al Formulario</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>