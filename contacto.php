<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Contacto | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100 bg-nude">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <h1 class="fw-bold text-cafe">Contacto</h1>
        <p class="text-muted mb-4">¿Tienes dudas sobre un producto o tu pedido? Estamos para ayudarte.</p>

        <?php if (isset($_GET["enviado"])) { ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> ¡Gracias por escribirnos! Te responderemos en menos de 24 horas.
            </div>
        <?php } ?>

        <div class="row g-4">

            <!-- Columna izquierda: datos de contacto -->
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card h-100 text-center">
                            <div class="card-body">
                                <i class="bi bi-envelope fs-2"></i>
                                <h6 class="fw-bold mt-2">Correo</h6>
                                <p class="small mb-0">hola@goodform.mx</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card h-100 text-center">
                            <div class="card-body">
                                <i class="bi bi-whatsapp fs-2"></i>
                                <h6 class="fw-bold mt-2">WhatsApp</h6>
                                <p class="small mb-0">55 1234 5678</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card h-100 text-center">
                            <div class="card-body">
                                <i class="bi bi-clock fs-2"></i>
                                <h6 class="fw-bold mt-2">Horario</h6>
                                <p class="small mb-0">Lunes a viernes<br>9:00 a 18:00 h</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card h-100 text-center">
                            <div class="card-body">
                                <i class="bi bi-geo-alt fs-2"></i>
                                <h6 class="fw-bold mt-2">Ubicación</h6>
                                <p class="small mb-0">Ciudad de México<br>Envíos a todo el país</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna derecha: formulario -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Envíanos un mensaje</h5>
                        <form action="procesar_contacto.php" method="post">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre:</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo:</label>
                                <input type="email" class="form-control" id="correo" name="correo" required>
                            </div>
                            <div class="mb-3">
                                <label for="mensaje" class="form-label">Mensaje:</label>
                                <textarea class="form-control" id="mensaje" name="mensaje" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-rosa">
                                <i class="bi bi-send"></i> Enviar mensaje
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preguntas frecuentes -->
        <h2 class="fw-bold h4 mt-5 mb-3">Preguntas frecuentes</h2>
        <div class="accordion" id="preguntas">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta1">
                        ¿Cuánto tarda mi pedido?
                    </button>
                </h2>
                <div id="pregunta1" class="accordion-collapse collapse show" data-bs-parent="#preguntas">
                    <div class="accordion-body">
                        De 3 a 5 días hábiles en todo México. En Ciudad de México, de 1 a 2 días.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta2">
                        ¿Puedo cambiar un producto?
                    </button>
                </h2>
                <div id="pregunta2" class="accordion-collapse collapse" data-bs-parent="#preguntas">
                    <div class="accordion-body">
                        Sí, tienes 15 días para cambios si el producto está sin usar y en su empaque original.
                        Los calcetines grip no tienen cambio por higiene.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta3">
                        ¿Qué formas de pago aceptan?
                    </button>
                </h2>
                <div id="pregunta3" class="accordion-collapse collapse" data-bs-parent="#preguntas">
                    <div class="accordion-body">
                        Tarjeta de crédito o débito. Puedes registrar tu tarjeta al crear tu cuenta.
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>