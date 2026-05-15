<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Reserva — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>views/styles.css">
</head>
<body class="auth-body" style="background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1600&h=900&fit=crop&crop=center'); background-size:cover; background-position:center;">
    <div class="auth-overlay"></div>

    <a class="back-link" href="<?= SITE_URL ?>index.php?action=misReservas">← Mis Reservas</a>

    <div class="auth-card editar-card">

        <div class="auth-header">
            <div class="auth-icon">✦</div>
            <h2>Editar Reserva</h2>
            <p>Modifica los datos de tu estadía</p>
        </div>

        <?php if (!empty($_SESSION['errors'])): ?>
            <div style="background:#fdecea;color:#c0392b;border:1px solid #f1948a;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:0.9rem;">
                ✗ <?= htmlspecialchars($_SESSION['errors']) ?>
                <?php unset($_SESSION['errors']); ?>
            </div>
        <?php endif; ?>

        <form action="<?= SITE_URL ?>index.php?action=updateReserva" method="POST">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <div class="form-group">
                <label>Tipo de habitación</label>
                <select name="tipo_habitacion" id="tipo_habitacion_edit" onchange="cargarHabitacionesEdit()">
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?= $t['id'] ?>"
                            data-precio="<?= $t['precio_base'] ?>"
                            <?= $data['type_room_id'] == $t['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?> — $<?= number_format($t['precio_base'], 0, ',', '.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Número de habitación</label>
                <select name="habitacion_id" id="numero_habitacion_edit" required>
                    <?php foreach ($habitaciones as $h): ?>
                        <option value="<?= $h['id'] ?>" <?= $data['habitacion_id'] == $h['id'] ? 'selected' : '' ?>>
                            Habitación <?= $h['number'] ?> — Piso <?= $h['floor'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <script>
            async function cargarHabitacionesEdit() {
                const tipoSelect = document.getElementById('tipo_habitacion_edit');
                const numSelect  = document.getElementById('numero_habitacion_edit');
                const tipoId     = tipoSelect.value;
                const precio     = tipoSelect.options[tipoSelect.selectedIndex].getAttribute('data-precio');
                if (precio) document.getElementById('inp-precio-edit').value = parseFloat(precio).toFixed(0);
                numSelect.innerHTML = '<option disabled>Cargando...</option>';
                try {
                    const res  = await fetch(`<?= SITE_URL ?>index.php?action=getRoomsByType&type_room_id=${tipoId}`);
                    const data = await res.json();
                    numSelect.innerHTML = '<option value="" disabled>Seleccione habitación</option>';
                    data.data.forEach(h => {
                        const pisoLabel = ['','Económico','Estándar','Superior','Suite','Presidencial'][h.floor] || `Piso ${h.floor}`;
                        numSelect.innerHTML += `<option value="${h.id}">Hab. ${h.number} — Piso ${h.floor} (${pisoLabel}) · ${h.tipo}</option>`;
                    });
                    if (data.data.length === 0) {
                        numSelect.innerHTML = '<option value="" disabled>No hay habitaciones disponibles de este tipo</option>';
                    }
                } catch(e) { console.log('Error:', e); }
            }
            </script>

            <div class="form-row">
                <div class="form-group">
                    <label>Fecha Entrada</label>
                    <input type="date" name="fecha_entrada" id="edit-entrada" value="<?= $data['fecha_entrada'] ?>" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Fecha Salida</label>
                    <input type="date" name="fecha_salida" id="edit-salida" value="<?= $data['fecha_salida'] ?>" min="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>N° Personas</label>
                    <input type="number" name="numero_personas" min="1" max="10" value="<?= $data['numero_personas'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Precio $</label>
                    <input type="number" name="precio" id="inp-precio-edit" step="0.01" value="<?= $data['precio'] ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Comida</label>
                <select name="comida">
                    <option value="Todo incluido" <?= $data['comida']=='Todo incluido' ? 'selected':'' ?>>Todo incluido</option>
                    <option value="Solo desayuno" <?= $data['comida']=='Solo desayuno' ? 'selected':'' ?>>Solo desayuno</option>
                    <option value="Sin comida"    <?= $data['comida']=='Sin comida'    ? 'selected':'' ?>>Sin comida</option>
                </select>
            </div>

            <div class="form-group">
                <label>Servicios adicionales</label>
                <div class="check-group">
                    <?php $servicios_arr = explode(', ', $data['servicios_adicionales'] ?? 'Ninguno'); ?>
                    <label><input type="checkbox" name="servicios_adicionales[]" value="Estacionamiento" <?= in_array('Estacionamiento', $servicios_arr) ? 'checked' : '' ?>> Estacionamiento</label>
                    <label><input type="checkbox" name="servicios_adicionales[]" value="Spa"              <?= in_array('Spa', $servicios_arr) ? 'checked' : '' ?>> Spa</label>
                    <label><input type="checkbox" name="servicios_adicionales[]" value="Ninguno"          <?= in_array('Ninguno', $servicios_arr) ? 'checked' : '' ?>> Ninguno</label>
                </div>
            </div>

            <div class="form-group">
                <label>Método de pago</label>
                <select name="metodo_pago">
                    <option value="Tarjeta de crédito" <?= $data['metodo_pago']=='Tarjeta de crédito' ? 'selected':'' ?>>Tarjeta de crédito</option>
                    <option value="Efectivo"           <?= $data['metodo_pago']=='Efectivo'           ? 'selected':'' ?>>Efectivo</option>
                    <option value="Transferencia"      <?= $data['metodo_pago']=='Transferencia'      ? 'selected':'' ?>>Transferencia</option>
                </select>
            </div>

            <button type="button" class="btn btn-primary btn-block" onclick="validarEdicion()">Guardar Cambios</button>
        </form>

    <style>
        .field-error-inline {
            display: block; color:
            margin-top: 5px; font-weight: 500;
        }
        .fecha-hint-edit {
            display: block; font-size: 0.73rem; color:
        }
        input.input-error { border-color:
    </style>
    <script>

        function hoyLocal() {
            const d  = new Date();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            return `${d.getFullYear()}-${mm}-${dd}`;
        }

        const inputEntrada = document.getElementById('edit-entrada');
        const inputSalida  = document.getElementById('edit-salida');
        const hoy = hoyLocal();

        inputEntrada.min = hoy;
        inputSalida.min  = hoy;

        ['edit-entrada', 'edit-salida'].forEach(function(id) {
            const inp  = document.getElementById(id);
            const hint = document.createElement('span');
            hint.className = 'fecha-hint-edit';
            hint.textContent = id === 'edit-entrada'
                ? 'No se permiten fechas pasadas'
                : 'Debe ser posterior a la fecha de entrada';
            inp.insertAdjacentElement('afterend', hint);

            const errSpan = document.createElement('span');
            errSpan.className = 'field-error-inline';
            errSpan.id = 'err-' + id;
            hint.insertAdjacentElement('afterend', errSpan);
        });

        inputEntrada.addEventListener('change', function() {
            const entrada = this.value;
            clearErr('edit-entrada');

            if (entrada < hoy) {
                showErr('edit-entrada', '⚠ No puedes reservar en una fecha que ya pasó');
                this.value = '';
                return;
            }

            const d = new Date(entrada + 'T00:00:00');
            d.setDate(d.getDate() + 1);
            const minSal = d.toISOString().split('T')[0];
            inputSalida.min = minSal;

            if (inputSalida.value && inputSalida.value <= entrada) {
                inputSalida.value = '';
                showErr('edit-salida', '⚠ La salida debe ser posterior a la entrada. Selecciónala de nuevo.');
            } else {
                clearErr('edit-salida');
            }
        });

        inputSalida.addEventListener('change', function() {
            const salida  = this.value;
            const entrada = inputEntrada.value;
            clearErr('edit-salida');

            if (salida < hoy) {
                showErr('edit-salida', '⚠ No puedes reservar en una fecha que ya pasó');
                this.value = '';
                return;
            }

            if (entrada && salida <= entrada) {
                showErr('edit-salida', '⚠ La salida debe ser posterior a la entrada — fechas cruzadas no permitidas');
                this.value = '';
                return;
            }
        });

        function validarEdicion() {
            clearErr('edit-entrada');
            clearErr('edit-salida');

            const entVal = inputEntrada.value;
            const salVal = inputSalida.value;
            let valido   = true;

            if (!entVal) {
                showErr('edit-entrada', 'La fecha de entrada es requerida');
                valido = false;
            } else if (entVal < hoy) {
                showErr('edit-entrada', '⚠ No puedes reservar en una fecha que ya pasó');
                valido = false;
            }

            if (!salVal) {
                showErr('edit-salida', 'La fecha de salida es requerida');
                valido = false;
            } else if (salVal < hoy) {
                showErr('edit-salida', '⚠ No puedes reservar en una fecha que ya pasó');
                valido = false;
            } else if (entVal && salVal <= entVal) {
                showErr('edit-salida', '⚠ La fecha de salida debe ser posterior a la de entrada — fechas cruzadas no permitidas');
                valido = false;
            }

            if (valido) document.querySelector('form').submit();
        }

        function showErr(fieldId, msg) {
            const errEl = document.getElementById('err-' + fieldId);
            if (errEl) errEl.textContent = msg;
            const inp = document.getElementById(fieldId);
            if (inp) inp.classList.add('input-error');
        }
        function clearErr(fieldId) {
            const errEl = document.getElementById('err-' + fieldId);
            if (errEl) errEl.textContent = '';
            const inp = document.getElementById(fieldId);
            if (inp) inp.classList.remove('input-error');
        }
    </script>
    </div>

</body>
</html>
