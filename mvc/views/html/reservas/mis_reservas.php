<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Reservas — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>views/styles.css">
    <style>
        .reservas-dashboard {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 20px 60px;
            font-family: 'Segoe UI', sans-serif;
        }
        .dash-welcome { font-size: 1.5rem; font-weight: 700; color:
        .dash-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 10px; }
        .dash-title { font-size: 1.15rem; font-weight: 600; color:
        .dash-report-btns { display: flex; gap: 8px; }
        .btn-report { padding: 7px 16px; border-radius: 6px; font-size: 0.82rem; font-weight: 600; cursor: pointer; text-decoration: none; border: 2px solid; transition: all .2s; }
        .btn-report-xls { border-color:
        .btn-report-xls:hover { background:
        .btn-report-pdf { border-color:
        .btn-report-pdf:hover { background:
        .dash-filters { display: flex; align-items: flex-end; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
        .filter-group { display: flex; flex-direction: column; gap: 4px; }
        .filter-group label { font-size: 0.78rem; font-weight: 600; color:
        .filter-group select { padding: 7px 12px; border: 1.5px solid
        .filter-group select:focus { outline: none; border-color:
        .btn-nueva-reserva { padding: 8px 20px; background:
        .btn-nueva-reserva:hover { background:
        .tabla-wrap { background:
        .tabla-reservas { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        .tabla-reservas thead tr { background:
        .tabla-reservas th { padding: 12px 14px; text-align: left; font-weight: 600; font-size: 0.82rem; letter-spacing: .5px; text-transform: uppercase; }
        .tabla-reservas tbody tr { border-bottom: 1px solid
        .tabla-reservas tbody tr:hover { background:
        .tabla-reservas td { padding: 12px 14px; color:
        .td-id { font-weight: 700; color:
        .badge-hab { display: inline-block; background:
        .fecha-tag { display: inline-block; font-size: 0.85rem; color:
        .acciones-td { display: flex; gap: 6px; align-items: center; }
        .btn-acc { padding: 5px 12px; border-radius: 5px; font-size: 0.78rem; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all .15s; }
        .btn-editar { background:
        .btn-editar:hover { background:
        .btn-eliminar { background:
        .btn-eliminar:hover { background:
        .btn-detalle { background:
        .btn-detalle:hover { background:
        .btn-imprimir { background:
        .btn-imprimir:hover { background:
        .empty-state { text-align: center; padding: 50px 20px; color:
        .empty-state .empty-icon { font-size: 3rem; margin-bottom: 10px; }
        .empty-state h4 { font-size: 1.1rem; color:
        .alert { padding: 12px 18px; border-radius: 8px; margin-bottom: 18px; font-size: 0.9rem; font-weight: 500; }
        .alert-success { background:
        .alert-error   { background:

        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 9000; align-items: center; justify-content: center; }
        .modal-overlay.active { display: flex; }
        .modal-box { background:
        .modal-close { position: absolute; top: 14px; right: 18px; background: none; border: none; font-size: 1.4rem; cursor: pointer; color:
        .modal-close:hover { color:
        .modal-title { font-size: 1.15rem; font-weight: 700; color:
        .mform-group { margin-bottom: 14px; }
        .mform-group label { display: block; font-size: 0.8rem; font-weight: 600; color:
        .mform-group input, .mform-group select { width: 100%; padding: 9px 12px; border: 1.5px solid
        .mform-group input:focus, .mform-group select:focus { outline: none; border-color:
        .mform-group input.input-error, .mform-group select.input-error { border-color:
        .field-error { color:
        .fecha-hint { font-size: 0.73rem; color:
        .mform-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .mcheck-group { display: flex; gap: 16px; flex-wrap: wrap; }
        .mcheck-group label { font-size: 0.88rem; font-weight: 400; color:
        .btn-confirmar { width: 100%; padding: 11px; background:
        .btn-confirmar:hover { background:
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container nav-inner">
            <a class="brand" href="<?= SITE_URL ?>">
                <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=80&h=80&fit=crop&crop=center" alt="Logo" class="nav-logo">
                <?= SITE_NAME ?>
            </a>
            <div class="nav-links">
                <a href="<?= SITE_URL ?>">Inicio</a>
                <?php if (isset($_SESSION['user']) && (int)$_SESSION['user']['role_id'] === 1): ?>
                    <a href="<?= SITE_URL ?>index.php?action=panelAdmin" class="btn btn-outline">Panel Admin</a>
                <?php endif; ?>
                <a href="#mis-reservas">Mis Reservas</a>
                <span class="nav-user">— <?= htmlspecialchars($_SESSION['user']['name']) ?> <?= htmlspecialchars($_SESSION['user']['last_name']) ?></span>
                <a href="<?= SITE_URL ?>index.php?action=logout" class="btn btn-outline">Cerrar sesion</a>
            </div>
        </div>
    </nav>

    <div class="reservas-dashboard">

        <div class="dash-welcome">
            Bienvenido, <?= htmlspecialchars($_SESSION['user']['name']) ?> <?= htmlspecialchars($_SESSION['user']['last_name']) ?>
        </div>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">✗ <?= htmlspecialchars($errors) ?></div>
        <?php endif; ?>

        <div class="dash-header" id="mis-reservas">
            <div class="dash-title">Tus Reservas</div>
        </div>

        <div class="dash-filters">
            <div class="filter-group">
                <label>Tipo hab.</label>
                <select id="filtro-tipo" onchange="filtrarTabla()">
                    <option value="">Todos</option>
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?= htmlspecialchars($t['nombre']) ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Piso</label>
                <select id="filtro-piso" onchange="filtrarTabla()">
                    <option value="">Todos</option>
                    <option value="1">🏢 Piso 1 — Económico</option>
                    <option value="2">🏢 Piso 2 — Estándar</option>
                    <option value="3">🏢 Piso 3 — Superior</option>
                    <option value="4">🏢 Piso 4 — Suite</option>
                    <option value="5">🏢 Piso 5 — Presidencial</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Habitación</label>
                <select id="filtro-hab" onchange="filtrarTabla()">
                    <option value="">Todas</option>
                    <?php foreach ($habitaciones as $h): ?>
                        <option value="<?= $h['id'] ?>">Hab. <?= htmlspecialchars($h['number']) ?> — Piso <?= $h['floor'] ?> (<?= htmlspecialchars($h['tipo']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn-nueva-reserva" onclick="abrirModal()">+ Reservar</button>
            <a href="<?= SITE_URL ?>index.php?action=reporteExcel" class="btn-report btn-report-xls" style="align-self:flex-end;">📊 Excel</a>
        </div>

        <div class="tabla-wrap">
            <?php if (empty($reservas)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🏨</div>
                    <h4>No tienes reservas creadas</h4>
                    <p>Usa el botón <strong>Reservar</strong> para crear tu primera reserva.</p>
                </div>
            <?php else: ?>
            <table class="tabla-reservas" id="tabla-reservas">
                <thead>
                    <tr>

                        <th>Habitación</th>
                        <th>Fecha Ini</th>
                        <th>Fecha Fin</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservas as $r): ?>

                        <td><span class="badge-hab">Hab. <?= $r['habitacion'] ?> — <?= htmlspecialchars($r['tipo_habitacion']) ?></span></td>
                        <td><span class="fecha-tag"><?= date('d/M/y', strtotime($r['fecha_entrada'])) ?></span></td>
                        <td><span class="fecha-tag"><?= date('d/M/y', strtotime($r['fecha_salida'])) ?></span></td>
                        <td>
                            <div class="acciones-td">
                                <a href="<?= SITE_URL ?>index.php?action=editReserva&id=<?= $r['id'] ?>" class="btn-acc btn-editar">Editar</a>
                                <a href="<?= SITE_URL ?>index.php?action=deleteReserva&id=<?= $r['id'] ?>"
                                   class="btn-acc btn-eliminar"
                                   onclick="return confirm('¿Eliminar esta reserva?')">Eliminar</a>
                                <a href="<?= SITE_URL ?>index.php?action=reporteReserva&id=<?= $r['id'] ?>" class="btn-acc btn-imprimir" title="Imprimir PDF de esta reserva" target="_blank">🖨️ PDF</a>
                                <a href="<?= SITE_URL ?>index.php?action=enviarEmail&id=<?= $r['id'] ?>" class="btn-acc" style="background:#eaf7f0;color:#27ae60;border:1px solid #a9dfbf;" title="Enviar confirmación por email" onclick="return confirm('¿Enviar correo de confirmación de esta reserva?')">📧 Email</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal-overlay" id="modal-reserva">
        <div class="modal-box">
            <button class="modal-close" onclick="cerrarModal()" title="Cerrar">×</button>
            <div class="modal-title">🏨 Nueva Reserva</div>

            <form action="<?= SITE_URL ?>index.php?action=createReserva" method="POST" id="form-reserva" novalidate>

                <div class="mform-group">
                    <label>Tipo de habitación</label>
                    <select name="tipo_habitacion" id="tipo_habitacion" required onchange="cargarHabitaciones()">
                        <option value="" selected disabled>Seleccione un tipo...</option>
                        <?php foreach ($tipos as $t): ?>
                            <option value="<?= $t['id'] ?>" data-precio="<?= $t['precio_base'] ?>">
                                <?= htmlspecialchars($t['nombre']) ?> — $<?= number_format($t['precio_base'], 0, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="field-error" id="err-tipo"></span>
                </div>

                <div class="mform-group">
                    <label>Número de habitación</label>
                    <select name="habitacion_id" id="numero_habitacion" required>
                        <option value="" selected disabled>Seleccione primero un tipo...</option>
                    </select>
                    <span class="field-error" id="err-hab"></span>
                </div>

                <div class="mform-group">
                    <label>Precio $</label>
                    <input type="number" name="precio" id="inp-precio" placeholder="Se llena automáticamente" step="0.01" min="0" required>
                    <span class="field-error" id="err-precio"></span>
                </div>

                <div class="mform-row">
                    <div class="mform-group">
                        <label>Fecha entrada</label>
                        <input type="date" name="fecha_entrada" id="inp-entrada" required>
                        <span class="fecha-hint">No se permiten fechas pasadas</span>
                        <span class="field-error" id="err-entrada"></span>
                    </div>
                    <div class="mform-group">
                        <label>Fecha salida</label>
                        <input type="date" name="fecha_salida" id="inp-salida" required>
                        <span class="fecha-hint">Debe ser posterior a la entrada</span>
                        <span class="field-error" id="err-salida"></span>
                    </div>
                </div>

                <div class="mform-row">
                    <div class="mform-group">
                        <label>N° personas</label>
                        <input type="number" name="numero_personas" min="1" max="10" value="1" required>
                    </div>
                    <div class="mform-group">
                        <label>Comida</label>
                        <select name="comida">
                            <option value="Todo incluido">Todo incluido</option>
                            <option value="Solo desayuno">Solo desayuno</option>
                            <option value="Sin comida">Sin comida</option>
                        </select>
                    </div>
                </div>

                <div class="mform-group">
                    <label>Servicios adicionales</label>
                    <div class="mcheck-group">
                        <label><input type="checkbox" name="servicios_adicionales[]" value="Estacionamiento"> Estacionamiento</label>
                        <label><input type="checkbox" name="servicios_adicionales[]" value="Spa"> Spa</label>
                    </div>
                </div>

                <div class="mform-group">
                    <label>Método de pago</label>
                    <select name="metodo_pago">
                        <option value="Tarjeta de crédito">Tarjeta de crédito</option>
                        <option value="Efectivo">Efectivo</option>
                        <option value="Transferencia">Transferencia</option>
                    </select>
                </div>

                <button type="button" class="btn-confirmar" onclick="validarFormulario()">Confirmar Reserva</button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>© <?= date('Y') ?> <span><?= SITE_NAME ?></span> &nbsp;·&nbsp; SENA Ibagué &nbsp;·&nbsp; Todos los derechos reservados</p>
    </footer>

    <script>

        function hoyLocal() {
            const d  = new Date();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            return `${d.getFullYear()}-${mm}-${dd}`;
        }

        function abrirModal() {
            document.getElementById('modal-reserva').classList.add('active');
            const hoy = hoyLocal();

            document.getElementById('inp-entrada').min = hoy;
            document.getElementById('inp-salida').min  = hoy;

            document.getElementById('inp-entrada').value = '';
            document.getElementById('inp-salida').value  = '';
            limpiarErrores();
        }
        function cerrarModal() {
            document.getElementById('modal-reserva').classList.remove('active');
            limpiarErrores();
        }
        document.getElementById('modal-reserva').addEventListener('click', function(e) {
            if (e.target === this) cerrarModal();
        });

        async function cargarHabitaciones() {
            const tipoSelect = document.getElementById('tipo_habitacion');
            const numSelect  = document.getElementById('numero_habitacion');
            const tipoId     = tipoSelect.value;
            const precio     = tipoSelect.options[tipoSelect.selectedIndex].getAttribute('data-precio');

            if (precio) document.getElementById('inp-precio').value = parseFloat(precio).toFixed(0);

            numSelect.innerHTML = '<option value="" disabled selected>Cargando habitaciones...</option>';

            try {
                const response     = await fetch(`<?= SITE_URL ?>index.php?action=getRoomsByType&type_room_id=${tipoId}`);
                const result       = await response.json();
                const habitaciones = result.data;

                numSelect.innerHTML = '<option value="" selected disabled>Seleccione una habitación</option>';
                habitaciones.forEach((hab) => {
                    numSelect.innerHTML += `<option value="${hab.id}">Hab. ${hab.number} — Piso ${hab.floor} (${['',"Económico","Estándar","Superior","Suite","Presidencial"][hab.floor] || "Piso "+hab.floor}) · ${hab.tipo}</option>`;
                });
                if (habitaciones.length === 0) {
                    numSelect.innerHTML = '<option value="" disabled>No hay habitaciones disponibles de este tipo</option>';
                }
            } catch (error) {
                numSelect.innerHTML = '<option value="" disabled>Error al cargar habitaciones</option>';
                console.log('Error cargando habitaciones:', error);
            }
        }

        document.getElementById('inp-entrada').addEventListener('change', function() {
            const hoy     = hoyLocal();
            const entrada = this.value;

            if (entrada < hoy) {
                mostrarError('err-entrada', '⚠ No puedes reservar en una fecha que ya pasó');
                this.value = '';
                return;
            }
            limpiarError('err-entrada');

            const d = new Date(entrada + 'T00:00:00');
            d.setDate(d.getDate() + 1);
            const minSalida   = d.toISOString().split('T')[0];
            const inputSalida = document.getElementById('inp-salida');
            inputSalida.min   = minSalida;

            if (inputSalida.value && inputSalida.value <= entrada) {
                inputSalida.value = '';
                mostrarError('err-salida', '⚠ La salida debe ser posterior a la entrada. Selecciónala de nuevo.');
            } else {
                limpiarError('err-salida');
            }
        });

        document.getElementById('inp-salida').addEventListener('change', function() {
            const hoy    = hoyLocal();
            const salida = this.value;
            const entrada = document.getElementById('inp-entrada').value;

            if (salida < hoy) {
                mostrarError('err-salida', '⚠ No puedes reservar en una fecha que ya pasó');
                this.value = '';
                return;
            }

            if (entrada && salida <= entrada) {
                mostrarError('err-salida', '⚠ La salida debe ser posterior a la entrada — no se permiten fechas cruzadas');
                this.value = '';
                return;
            }

            limpiarError('err-salida');
        });

        function validarFormulario() {
            limpiarErrores();

            const hoy      = hoyLocal();
            const habId    = document.getElementById('numero_habitacion').value;
            const entradaV = document.getElementById('inp-entrada').value;
            const salidaV  = document.getElementById('inp-salida').value;
            const precioV  = document.getElementById('inp-precio').value;
            let valido = true;

            if (!habId) {
                mostrarError('err-hab', 'Debes seleccionar una habitación');
                valido = false;
            }
            if (!precioV || parseFloat(precioV) <= 0) {
                mostrarError('err-precio', 'El precio debe ser mayor a 0');
                valido = false;
            }

            if (!entradaV) {
                mostrarError('err-entrada', 'La fecha de entrada es requerida');
                valido = false;
            } else if (entradaV < hoy) {
                mostrarError('err-entrada', '⚠ No puedes reservar en una fecha que ya pasó');
                valido = false;
            }

            if (!salidaV) {
                mostrarError('err-salida', 'La fecha de salida es requerida');
                valido = false;
            } else if (salidaV < hoy) {
                mostrarError('err-salida', '⚠ No puedes reservar en una fecha que ya pasó');
                valido = false;
            } else if (entradaV && salidaV <= entradaV) {

                mostrarError('err-salida', '⚠ La fecha de salida debe ser posterior a la de entrada — fechas cruzadas no permitidas');
                valido = false;
            }

            if (valido) document.getElementById('form-reserva').submit();
        }

        function mostrarError(id, msg) {
            const el = document.getElementById(id);
            if (!el) return;
            el.textContent = msg;

            let sib = el.previousElementSibling;
            while (sib && sib.tagName === 'SPAN') sib = sib.previousElementSibling;
            if (sib) sib.classList.add('input-error');
        }
        function limpiarError(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.textContent = '';
            let sib = el.previousElementSibling;
            while (sib && sib.tagName === 'SPAN') sib = sib.previousElementSibling;
            if (sib) sib.classList.remove('input-error');
        }
        function limpiarErrores() {
            ['err-hab','err-precio','err-entrada','err-salida'].forEach(limpiarError);
        }

        function filtrarTabla() {
            const tipoFiltro = document.getElementById('filtro-tipo').value.toLowerCase();
            const pisoFiltro = document.getElementById('filtro-piso').value;
            const habFiltro  = document.getElementById('filtro-hab').value;
            document.querySelectorAll('#tabla-reservas tbody tr').forEach(function(fila) {
                const habNombre = (fila.getAttribute('data-hab-nombre') || '').toLowerCase();
                const habId     = fila.getAttribute('data-hab-id');
                const piso      = fila.getAttribute('data-piso');
                const ok = (!tipoFiltro || habNombre.includes(tipoFiltro)) &&
                           (!pisoFiltro || piso === pisoFiltro) &&
                           (!habFiltro  || habId === habFiltro);
                fila.style.display = ok ? '' : 'none';
            });
        }
    </script>
</body>
</html>
