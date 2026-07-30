<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?= getBaseUrl() ?>?action=dashboard">
                <i class="fas fa-dice-d6 me-2"></i>BingoStart Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?>
                            <span class="badge bg-info ms-1"><?= htmlspecialchars($usuario['rol_nombre']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item text-danger" href="<?= getBaseUrl() ?>?action=logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
                <p class="text-muted">Resumen general del sistema de bingos</p>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1 small">Bingos Activos</p>
                                <h3 class="fw-bold mb-0 text-success"><?= $bingos_activos ?></h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-play-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1 small">En Proceso</p>
                                <h3 class="fw-bold mb-0 text-warning"><?= $bingos_proceso ?></h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-spinner fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1 small">Finalizados Hoy</p>
                                <h3 class="fw-bold mb-0 text-info"><?= $bingos_finalizados_hoy ?></h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check-circle fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-1 small">Ganancia Hoy</p>
                                <h3 class="fw-bold mb-0 text-primary">$<?= number_format($ganancia_hoy, 0, ',', '.') ?></h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>Últimos Bingos Creados</h5>
                    <a href="<?= getBaseUrl() ?>?action=nuevo_bingo" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Nuevo Bingo
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Creador</th>
                                <th>Valor Fracción</th>
                                <th>Fracc. Vendidas</th>
                                <th>Premio</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($ultimos_bingos)): ?>
                                <tr><td colspan="9" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>No hay bingos creados aún
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($ultimos_bingos as $bingo): ?>
                                    <tr>
                                        <td><strong>#<?= $bingo['id_bingo'] ?></strong></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($bingo['nombre_tipo']) ?></span></td>
                                        <td><?= htmlspecialchars($bingo['creador_nombre'] . ' ' . $bingo['creador_apellido']) ?></td>
                                        <td>$<?= number_format($bingo['valor_fraccion'], 0, ',', '.') ?></td>
                                        <td><?= $bingo['fracciones_vendidas'] ?></td>
                                        <td>$<?= number_format($bingo['premio_bingo'], 0, ',', '.') ?></td>
                                        <td><?php
                                            $e = [1=>['Activo','bg-success'],2=>['En Proceso','bg-warning text-dark'],3=>['Finalizado','bg-secondary'],4=>['Cancelado','bg-danger']];
                                            $s = $e[$bingo['estado']] ?? ['?','bg-dark'];
                                            ?><span class="badge <?= $s[1] ?>"><?= $s[0] ?></span>
                                        </td>
                                        <td class="small"><?= date('d/m/Y H:i', strtotime($bingo['created_at'])) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <?php if ($bingo['estado'] == 3): ?>
                                                    <a href="<?= getBaseUrl() ?>?action=ver_bingo&id=<?= $bingo['id_bingo'] ?>" class="btn btn-outline-primary" title="Ver"><i class="fas fa-eye"></i></a>
                                                <?php elseif ($bingo['estado'] == 1): ?>
                                                    <a href="<?= getBaseUrl() ?>?action=editar_bingo&id=<?= $bingo['id_bingo'] ?>" class="btn btn-outline-warning" title="Editar todo"><i class="fas fa-edit"></i></a>
                                                <?php elseif ($bingo['estado'] == 2): ?>
                                                    <a href="<?= getBaseUrl() ?>?action=editar_bingo&id=<?= $bingo['id_bingo'] ?>" class="btn btn-outline-secondary" title="Editar (excepto tipo de bingo)"><i class="fas fa-edit"></i></a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
