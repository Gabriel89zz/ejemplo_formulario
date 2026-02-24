<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Maestro - Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white p-3">
                    <h3 class="mb-0"><i class="bi bi-ui-checks"></i> Formulario de Configuración Completa</h3>
                </div>
                <div class="card-body p-4">
                    <form action="procesar.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-person"></i> Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: Gabriel Torres" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-key"></i> Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                                <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-hash"></i> Edad</label>
                                <input type="number" name="edad" class="form-control" min="1" max="100">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-calendar-event"></i> Fecha de Nacimiento</label>
                                <input type="date" name="fecha" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-clock"></i> Hora de Registro</label>
                                <input type="time" name="hora" class="form-control">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-palette"></i> Color Favorito</label>
                                <input type="color" name="color" class="form-control form-control-color w-100" value="#0d6efd">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-sliders"></i> Nivel de Satisfacción</label>
                                <input type="range" name="nivel" class="form-range" min="0" max="10">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-flag"></i> País (Simple)</label>
                                <select name="pais" class="form-select">
                                    <option value="Mexico">México</option>
                                    <option value="España">España</option>
                                    <option value="Argentina">Argentina</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-layers"></i> Tecnologías (Múltiple)</label>
                                <select name="tech[]" class="form-select" multiple>
                                    <option value="PHP">PHP</option>
                                    <option value="Laravel">Laravel</option>
                                    <option value="Nginx">Nginx</option>
                                    <option value="Docker">Docker</option>
                                </select>
                                <small class="text-muted">Mantén Ctrl para elegir varios</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label d-block"><i class="bi bi-check2-square"></i> Suscripción</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="newsletter" id="news" value="Si">
                                    <label class="form-check-label" for="news">Recibir noticias</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block"><i class="bi bi-gender-ambiguous"></i> Género</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="genero" value="M" id="m">
                                    <label class="form-check-label" for="m">M</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="genero" value="F" id="f">
                                    <label class="form-check-label" for="f">F</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-chat-left-text"></i> Biografía</label>
                            <textarea name="bio" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-file-earmark-arrow-up"></i> Subir Avatar</label>
                            <input type="file" name="archivo" class="form-control">
                        </div>

                        <input type="hidden" name="token" value="abc123xyz">

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="reset" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                            </button>
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-send"></i> Enviar Datos
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>