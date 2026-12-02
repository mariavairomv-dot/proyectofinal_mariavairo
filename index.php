<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Good Form — Wellness store</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include "includes/navbar.php"; ?>

    <main class="flex-grow-1">

        <!-- 1. Portada -->
        <section class="bg-nude py-5">
            <div class="container px-4 px-lg-5 py-lg-4">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 text-center text-lg-start">
                        <p class="text-rosa text-uppercase fw-bold small mb-2">Wellness store</p>
                        <h1 class="display-4 fw-bold text-cafe">Muévete con buena forma</h1>
                        <p class="lead text-muted mb-4">
                            Accesorios para Pilates, barre y baile, pensados para que te sientas cómoda,
                            segura y con estilo en cada clase.
                        </p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                            <a href="catalogo.php" class="btn btn-rosa btn-lg">Ver catálogo</a>
                            <?php if (!isset($_SESSION["id_usuario"])) { ?>
                                <a href="registro.php" class="btn btn-outline-dark btn-lg">Crear cuenta</a>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="foto.php?id=1" class="img-fluid rounded-4 shadow" alt="Mat de Pilates rosa">
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Beneficios -->
        <section class="container px-4 px-lg-5 py-5">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <i class="bi bi-truck fs-1 text-rosa"></i>
                    <h2 class="h6 fw-bold mt-2 text-cafe">Envíos a todo México</h2>
                    <p class="small text-muted mb-0">De 3 a 5 días hábiles.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-shield-check fs-1 text-rosa"></i>
                    <h2 class="h6 fw-bold mt-2 text-cafe">Pago seguro</h2>
                    <p class="small text-muted mb-0">Con tarjeta de crédito o débito.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-arrow-repeat fs-1 text-rosa"></i>
                    <h2 class="h6 fw-bold mt-2 text-cafe">Cambios fáciles</h2>
                    <p class="small text-muted mb-0">Tienes 15 días para cambiar tu producto.</p>
                </div>
            </div>
        </section>

        <!-- 3. Colecciones -->
        <section class="container px-4 px-lg-5 pb-5">
            <h2 class="fw-bold text-center text-cafe mb-1">Colecciones</h2>
            <p class="text-center text-muted mb-4">Encuentra lo que necesitas para tu práctica.</p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="foto.php?id=1" class="card-img-top" alt="Mats">
                        <div class="card-body text-center">
                            <h3 class="h5 fw-bold text-cafe">Mats</h3>
                            <p class="small text-muted">Para tu práctica de Pilates y yoga.</p>
                            <a href="catalogo.php?categoria=1" class="btn btn-sm btn-outline-dark stretched-link">Ver mats</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="foto.php?id=4" class="card-img-top" alt="Calcetines grip">
                        <div class="card-body text-center">
                            <h3 class="h5 fw-bold text-cafe">Calcetines grip</h3>
                            <p class="small text-muted">Antideslizantes para reformer, barre y baile.</p>
                            <a href="catalogo.php?categoria=2" class="btn btn-sm btn-outline-dark stretched-link">Ver calcetines</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="foto.php?id=8" class="card-img-top" alt="Bolsos">
                        <div class="card-body text-center">
                            <h3 class="h5 fw-bold text-cafe">Bolsos</h3>
                            <p class="small text-muted">Lleva todo tu equipo al estudio.</p>
                            <a href="catalogo.php?categoria=5" class="btn btn-sm btn-outline-dark stretched-link">Ver bolsos</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Banner de la marca -->
        <section class="container px-4 px-lg-5 pb-5">
            <div class="bg-rosa rounded-4 p-5 text-center">
                <i class="bi bi-flower1 fs-1 text-rosa"></i>
                <h2 class="fw-bold text-cafe mt-2">Hecho para estudios de Pilates, barre y baile</h2>
                <p class="text-cafe mb-4">¿Tienes un estudio y quieres equipar tus clases? Escríbenos.</p>
                <a href="contacto.php" class="btn btn-dark">Contáctanos</a>
            </div>
        </section>

    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>