<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>views/styles.css">
    <style>
        .admin-dashboard { max-width: 1100px; margin: 40px auto; padding: 0 20px 60px; font-family: 'Segoe UI', sans-serif; }
        .admin-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; flex-wrap: wrap; gap: 10px; }
        .admin-title { font-size: 1.5rem; font-weight: 700; color:
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background:
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; color:
        .stat-card .stat-label { font-size: 0.85rem; color:
        .admin-actions { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .btn-admin { padding: 8px 18px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; cursor: pointer; text-decoration: none; border: 2px solid; transition: all .2s; }
        .btn-admin-pdf { border-color:
        .btn-admin-pdf:hover { background:
        .btn-admin-xls { border-color:
        .btn-admin-xls:hover { background:
        .admin-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; background:
        .admin-table thead tr { background:
        .admin-table th { padding: 12px 10px; text-align: left; font-weight: 600; font-size: 0.78rem; letter-spacing: .5px; text-transform: uppercase; }
        .admin-table td { padding: 10px; color:
        .admin-table tbody tr:hover { background:
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
        .badge-hab { background:
        .badge-user { background:
        .alert { padding: 12px 18px; border-radius: 8px; margin-bottom: 18px; font-size: 0.9rem; font-weight: 500; }
        .alert-success { background:
        .alert-error { background:
        .btn-delete { padding: 5px 12px; border-radius: 5px; font-size: 0.78rem; font-weight: 600; background:
        .btn-delete:hover { background:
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
                <span class="nav-user">— Administrador</span>
                <a href="<?= SITE_URL ?>index.php?action=logout" class="btn btn-outline">Cerrar sesion</a>
            </div>
        </div>
    </nav>

    <div class="admin-dashboard">
        <div class="admin-header">
            <div class="admin-title">Panel de Administrador</div>
        </div>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">✗ <?= htmlspecialchars($errors) ?></div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_reservas'] ?></div>
                <div class="stat-label">Total Reservas</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_clientes'] ?></div>
                <div class="stat-label">Clientes</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">$<?= number_format($stats['total_ingresos'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-label">Ingresos Totales</div>
            </div>
        </div>

        <div class="admin-actions">
            <a href="<?= SITE_URL ?>index.php?action=adminReportePDF" class="btn-admin btn-admin-pdf" target="_blank">📄 Reporte PDF General</a>
            <a href="<?= SITE_URL ?>index.php?action=adminReporteExcel" class="btn-admin btn-admin-xls">📊 Exportar Excel</a>
        </div>

        <?php if (empty($reservas)): ?>
            <div style="text-align:center; padding:50px 20px; color:#aaa;">
                <div style="font-size:3rem; margin-bottom:10px;">🏨</div>
                <h4>No hay reservas registradas</h4>
            </div>
        <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Email</th>
                    <th>Habitacion</th>
                    <th>Tipo</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservas as $r): ?>
                <tr>
                    <td><strong style="color:#c8a45a;"><?= $r['id'] ?></strong></td>
                    <td><span class="badge badge-user"><?= htmlspecialchars($r['name'] . ' ' . $r['last_name']) ?></span></td>
                    <td><?= htmlspecialchars($r['email']) ?></td>
                    <td><span class="badge badge-hab">Hab. <?= htmlspecialchars($r['habitacion']) ?></span></td>
                    <td><?= htmlspecialchars($r['tipo_habitacion']) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['fecha_entrada'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['fecha_salida'])) ?></td>
                    <td><strong>$<?= number_format($r['precio'], 0, ',', '.') ?></strong></td>
                    <td>
                        <a href="<?= SITE_URL ?>index.php?action=adminDeleteReserva&id=<?= $r['id'] ?>"
                           class="btn-delete"
                           onclick="return confirm('¿Eliminar esta reserva?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>© <?= date('Y') ?> <span><?= SITE_NAME ?></span> &nbsp;·&nbsp; SENA Ibagué &nbsp;·&nbsp; Todos los derechos reservados</p>
    </footer>
</body>
</html>
