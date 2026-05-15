<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>views/styles.css">
</head>
<body>

    <nav class="navbar">
        <div class="container nav-inner">
            <a class="brand" href="<?= SITE_URL ?>">
                <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=80&h=80&fit=crop&crop=center" alt="Logo" class="nav-logo">
                <?= SITE_NAME ?>
            </a>
            <div class="nav-links">
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ((int)$_SESSION['user']['role_id'] === 1): ?>
                        <a href="<?= SITE_URL ?>index.php?action=panelAdmin" class="btn btn-outline">Panel Admin</a>
                    <?php else: ?>
                        <a href="<?= SITE_URL ?>index.php?action=misReservas" class="btn btn-outline">Mis Reservas</a>
                    <?php endif; ?>
                    <span class="nav-user"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                    <a href="<?= SITE_URL ?>index.php?action=logout" class="btn btn-outline">Cerrar sesion</a>
                <?php else: ?>
                    <a href="#habitaciones">Habitaciones</a>
                    <a href="#servicios">Servicios</a>
                    <a href="#experiencias">Experiencias</a>
                    <a href="#contacto">Contacto</a>
                    <a href="<?= SITE_URL ?>index.php?action=getFormLoginUser"    class="btn btn-outline">Ingresar</a>
                    <a href="<?= SITE_URL ?>index.php?action=getFormRegisterUser" class="btn btn-success">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero" style="background-image: url('https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=1600&h=800&fit=crop&crop=center'); background-size: cover; background-position: center;">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <p class="hero-eyebrow">Bella Vista · Ibagué · Colombia</p>
            <h1>Donde el confort<br>encuentra la <em>elegancia</em></h1>
            <p>Un hotel de distinción en el corazón de la Ciudad Musical. Cada detalle ha sido pensado para ofrecerte una estadía memorable, entre la tranquilidad académica y el lujo contemporáneo.</p>
            <div class="hero-btns">
                <a href="<?= SITE_URL ?>index.php?action=getFormRegisterUser" class="btn btn-primary">Reservar ahora</a>
                <a href="#habitaciones" class="btn btn-outline-white">Ver habitaciones</a>
            </div>
        </div>
    </section>

    <section class="section" id="habitaciones">
        <div class="container">
            <span class="section-label">Alojamiento</span>
            <h2 class="section-title">Nuestras Habitaciones</h2>
            <p class="section-sub">Cinco categorías diseñadas para cada tipo de huésped</p>

            <div class="cards">

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1631049552240-59c37f38802b?w=600&h=350&fit=crop&crop=center" alt="Habitación Económica" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Económica</span>
                        <h3>Habitación Económica</h3>
                        <p>Cómoda y asequible para el viajero práctico. Cama sencilla, baño privado, WiFi y todo lo esencial para una estadía tranquila. Desde $80.OOO/noche.</p>
                    </div>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=600&h=350&fit=crop&crop=center" alt="Habitación Estándar" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Estándar</span>
                        <h3>Habitación Estándar</h3>
                        <p>El equilibrio perfecto entre confort y precio. Cama doble, escritorio de trabajo, closet amplio y baño con acabados modernos. Desde $120.OOO/noche.</p>
                    </div>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?w=600&h=350&fit=crop&crop=center" alt="Habitación Platino" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Platino</span>
                        <h3>Habitación Platino</h3>
                        <p>Mayor espacio y acabados premium. Cama king, sala de lectura, minibar y baño con ducha lluvia y productos de lujo. Desde $180.OOO/noche.</p>
                    </div>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=600&h=350&fit=crop&crop=center" alt="Habitación Suite" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Suite</span>
                        <h3>Habitación Suite</h3>
                        <p>Sala de estar privada, escritorio ejecutivo, bañera de hidroterapia, minibar selecto y servicio de mayordomo personalizado. Desde $250.000/noche.</p>
                    </div>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1540518614846-7eded433c457?w=600&h=350&fit=crop&crop=center" alt="Habitación Presidencial" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Presidencial</span>
                        <h3>Habitación Presidencial</h3>
                        <p>La experiencia máxima. Dos ambientes, terraza privada, bañera panorámica, comedor y servicio personalizado 24/7. Desde $400.000/noche.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="section section-dark" id="servicios">
        <div class="container">
            <span class="section-label">Lo que ofrecemos</span>
            <h2 class="section-title">Nuestros Servicios</h2>
            <p class="section-sub">Todo lo que necesitas para una estadía perfecta</p>

            <div class="cards-sm">

                <div class="card card-dark">
                    <img src="https://images.unsplash.com/photo-1600334129128-685c5582fd35?w=500&h=280&fit=crop&crop=center" alt="Spa" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Bienestar</span>
                        <h3>Spa & Relajación</h3>
                        <p>Tratamientos faciales, masajes terapéuticos, aromaterapia y sauna. Un espacio de paz absoluta para recuperar la energía.</p>
                    </div>
                </div>

                <div class="card card-dark">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=500&h=280&fit=crop&crop=center" alt="Restaurante" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Gastronomía</span>
                        <h3>Restaurante Gourmet</h3>
                        <p>Carta de autor con ingredientes locales frescos. Desayuno buffet, almuerzos ejecutivos y cenas de alta cocina.</p>
                    </div>
                </div>

                <div class="card card-dark">
                    <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=500&h=280&fit=crop&crop=center" alt="Piscina" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Recreación</span>
                        <h3>Piscina & Jardines</h3>
                        <p>Piscina temperada rodeada de jardines tropicales. Tumbonas, servicio de bebidas y área de sombra climatizada.</p>
                    </div>
                </div>

                <div class="card card-dark">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=500&h=280&fit=crop&crop=center" alt="Gimnasio" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Fitness</span>
                        <h3>Centro Fitness</h3>
                        <p>Equipos de última generación, clases de yoga, pilates y entrenamiento funcional con instructores certificados.</p>
                    </div>
                </div>

                <div class="card card-dark">
                    <img src="https://images.unsplash.com/photo-1431540015161-0bf868a2d407?w=500&h=280&fit=crop&crop=center" alt="Eventos" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Eventos</span>
                        <h3>Salones de Eventos</h3>
                        <p>Espacios para conferencias, reuniones corporativas y celebraciones. Equipos audiovisuales y servicio de catering incluidos.</p>
                    </div>
                </div>

                <div class="card card-dark">
                    <img src="https://images.unsplash.com/photo-1560347876-aeef00ee58a1?w=500&h=280&fit=crop&crop=center" alt="Concierge" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Atención</span>
                        <h3>Concierge 24h</h3>
                        <p>Servicio de conserjería disponible todo el día. Traslados, reservas de restaurantes, tours y cualquier necesidad que tengas.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="section section-grey" id="experiencias">
        <div class="container">
            <span class="section-label">Más que un hotel</span>
            <h2 class="section-title">Experiencias Únicas</h2>
            <p class="section-sub">Actividades y servicios que hacen tu estadía inolvidable</p>

            <div class="cards-4">

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1551632436-cbf8dd35adfa?w=500&h=260&fit=crop&crop=center" alt="Bar" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Bebidas</span>
                        <h3>Sky Bar</h3>
                        <p>Cócteles artesanales y selección de vinos premium con vista panorámica.</p>
                    </div>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1498654896293-37aacf113fd9?w=500&h=260&fit=crop&crop=center" alt="Desayuno" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Mañanas</span>
                        <h3>Desayuno Buffet</h3>
                        <p>Amplia selección de productos locales e internacionales cada mañana.</p>
                    </div>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=260&fit=crop&crop=center" alt="Tours" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Turismo</span>
                        <h3>Tours Locales</h3>
                        <p>Recorridos guiados por los atractivos turísticos de Ibagué y el Tolima.</p>
                    </div>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=260&fit=crop&crop=center" alt="Room service" class="card-img">
                    <div class="card-body">
                        <span class="card-tag">Comodidad</span>
                        <h3>Room Service</h3>
                        <p>Servicio a la habitación disponible las 24 horas con menú completo.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="footer" id="contacto">
        <p>© <?= date('Y') ?> <span><?= SITE_NAME ?></span> &nbsp;·&nbsp; SENA Centro de Industria y Construcción, Ibagué &nbsp;·&nbsp; Todos los derechos reservados</p>
    </footer>

</body>
</html>
