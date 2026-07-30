<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Mis Bingos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetAdmin('assets/css/style.css') ?>">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-dice-d6 me-2"></i>BingoStart Jugador
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($jugador['nombre']) ?>
                </span>
                <a href="<?= baseUrlAdmin() ?>?action=logout" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Salir
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="fw-bold"><i class="fas fa-calendar-day me-2"></i>Bingos de Hoy</h3>
                <p class="text-muted"><?= date('d/m/Y') ?></p>
            </div>
        </div>

        <?php if (empty($bingos)): ?>
        <div class="text-center py-5">
            <i class="fas fa-dice-d6 fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No hay bingos disponibles hoy</h5>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($bingos as $b): 
                $estado = $b['estado'];
                $estadoTexto = match($estado) {
                    1 => ['badge' => 'bg-warning text-dark', 'texto' => 'Activo'],
                    2 => ['badge' => 'bg-info text-dark', 'texto' => 'En Proceso'],
                    3 => ['badge' => 'bg-secondary', 'texto' => 'Finalizado'],
                    default => ['badge' => 'bg-dark', 'texto' => 'Desconocido']
                };
                $btnClase = match($estado) {
                    1 => 'btn-success',
                    2 => 'btn-warning',
                    3 => 'btn-secondary',
                    default => 'btn-dark'
                };
                $btnTexto = match($estado) {
                    1 => '<i class="fas fa-play me-1"></i>Comenzar',
                    2 => '<i class="fas fa-redo me-1"></i>Reanudar',
                    3 => '<i class="fas fa-eye me-1"></i>Ver resultado',
                    default => 'Acción'
                };
            ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold mb-0">
                                Bingo #<?= $b['id_bingo'] ?>
                            </h5>
                            <span class="badge <?= $estadoTexto['badge'] ?>">
                                <?= $estadoTexto['texto'] ?>
                            </span>
                        </div>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-tag me-1"></i><?= ucfirst($b['nombre_tipo']) ?>
                            <br>
                            <i class="fas fa-trophy me-1"></i>Premio: $<?= number_format($b['premio_bingo'], 0, ',', '.') ?>
                            <br>
                            <i class="fas fa-dollar-sign me-1"></i>Fracción: $<?= number_format($b['valor_fraccion'], 0, ',', '.') ?>
                        </p>
                        <a href="<?= baseUrlAdmin() ?>?action=jugar&id=<?= $b['id_bingo'] ?>" 
                           class="btn <?= $btnClase ?> w-100 fw-bold">
                            <?= $btnTexto ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</body>
</html>
