<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Ver Bingo #<?= $bingo['id_bingo'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?= getBaseUrl() ?>?action=dashboard">
                <i class="fas fa-arrow-left me-2"></i>BingoStart Admin
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($usuario['nombre']) ?>
                </span>
                <a href="<?= getBaseUrl() ?>?action=logout" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Salir
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="fw-bold mb-0"><i class="fas fa-info-circle me-2"></i>Bingo #<?= $bingo['id_bingo'] ?> - <span class="badge bg-secondary"><?= ucfirst($bingo['nombre_tipo']) ?></span></h4>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Valor Fracción</small>
                            <h4 class="fw-bold mb-0">$<?= number_format($bingo['valor_fraccion'], 0, ',', '.') ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Fracc. Vendidas</small>
                            <h4 class="fw-bold mb-0"><?= $bingo['fracciones_vendidas'] ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Premio Bingo</small>
                            <h4 class="fw-bold mb-0 text-success">$<?= number_format($bingo['premio_bingo'], 0, ',', '.') ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Ganancia</small>
                            <h4 class="fw-bold mb-0 text-primary">$<?= number_format($bingo['ganancia'], 0, ',', '.') ?></h4>
                        </div>
                    </div>
                </div>

                <?php if ($bingo['lleva_lineas']): ?>
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Líneas</small>
                            <h4 class="fw-bold mb-0"><?= $bingo['cantidad_lineas'] ?> x $<?= number_format($bingo['precio_linea'], 0) ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">4 Esquinas</small>
                            <h4 class="fw-bold mb-0">$<?= number_format($bingo['premio_cuatro_esquinas'], 0) ?></h4>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Total Números</small>
                            <h4 class="fw-bold mb-0"><?= $bingo['total_numeros'] ?> / 90</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Velocidad</small>
                            <h4 class="fw-bold mb-0"><?= $bingo['velocidad_segundos'] ?>s</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Creado por</small>
                            <h4 class="fw-bold mb-0 small"><?= htmlspecialchars($bingo['creador_nombre'] . ' ' . $bingo['creador_apellido']) ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-light rounded p-3 text-center">
                            <small class="text-muted">Fecha</small>
                            <h4 class="fw-bold mb-0 small"><?= date('d/m/Y H:i', strtotime($bingo['created_at'])) ?></h4>
                        </div>
                    </div>
                </div>

                <?php if (!empty($numeros_sorteados)): ?>
                <h5 class="fw-bold mt-4"><i class="fas fa-list-ol me-2"></i>Números Sorteados (<?= count($numeros_sorteados) ?>)</h5>
                <div class="d-flex flex-wrap gap-1 mt-2">
                    <?php foreach ($numeros_sorteados as $n): ?>
                        <span class="badge bg-<?= ($n['tipo_sorteo'] == 'loco' && $n['opuesto'] !== null && $n['opuesto'] == (91 - $n['numero'])) ? 'danger' : 'success' ?> p-2" style="font-size:0.9rem;">
                            <?= $n['numero'] ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="<?= getBaseUrl() ?>?action=dashboard" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Volver al Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
