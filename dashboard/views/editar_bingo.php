<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Editar Bingo #<?= $bingo['id_bingo'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?= getBaseUrl() ?>?action=dashboard"><i class="fas fa-dice-d6 me-2"></i>BingoStart Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?>
                            <span class="badge bg-info ms-1"><?= htmlspecialchars($usuario['rol_nombre']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= getBaseUrl() ?>?action=dashboard"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= getBaseUrl() ?>?action=logout"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= getBaseUrl() ?>?action=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Editar Bingo #<?= $bingo['id_bingo'] ?></li>
                    </ol>
                </nav>
                <h2 class="fw-bold"><i class="fas fa-edit me-2"></i>Editar Bingo #<?= $bingo['id_bingo'] ?></h2>
                <p class="text-muted">Modifica los parametros del bingo</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="row g-4">
                    <input type="hidden" id="id_bingo_hidden" value="<?= $bingo['id_bingo'] ?>">

                    <div class="col-12">
                        <h5 class="fw-bold text-primary border-bottom pb-2"><i class="fas fa-dice me-2"></i>Configuracion del Bingo</h5>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Tipo de Bingo</label>
                        <select class="form-select form-select-lg" id="id_tipo_bingo" <?= ($bingo['estado'] != 1) ? 'disabled' : '' ?>>
                            <?php foreach ($tipos_bingo as $tipo): ?>
                                <option value="<?= $tipo['id_tipo_bingo'] ?>" <?= $tipo['id_tipo_bingo'] == $bingo['id_tipo_bingo'] ? 'selected' : '' ?>><?= ucfirst($tipo['nombre_tipo']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($bingo['estado'] != 1): ?><div class="form-text text-warning"><i class="fas fa-lock me-1"></i>No se puede cambiar (bingo en proceso)</div><?php endif; ?>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Cartones por Fraccion</label>
                        <select class="form-select form-select-lg" id="cartones_por_fraccion">
                            <?php for ($i = 2; $i <= 8; $i++): ?>
                                <option value="<?= $i ?>" <?= $i == $bingo['cartones_por_fraccion'] ? 'selected' : '' ?>><?= $i ?> cartones</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2"><i class="fas fa-dollar-sign me-2"></i>Precios y Ventas</h5>
                    </div>

                    <div class="col-12 col-md-4"><label class="form-label fw-semibold">Valor Fraccion ($)</label><input type="number" class="form-control form-control-lg" id="valor_fraccion" step="0.01" min="0" value="<?= $bingo['valor_fraccion'] ?>"></div>
                    <div class="col-12 col-md-4"><label class="form-label fw-semibold">Valor Carton Individual</label><input type="text" class="form-control form-control-lg" id="valor_carton" readonly style="background:#f0f0f0;font-weight:700;" placeholder="0.00"></div>
                    <div class="col-12 col-md-4"><label class="form-label fw-semibold">Fracciones Vendidas</label><input type="number" class="form-control form-control-lg" id="fracciones_vendidas" min="0" value="<?= $bingo['fracciones_vendidas'] ?>"></div>
                    <div class="col-12 col-md-4"><label class="form-label fw-semibold">Cartones Sueltos Vendidos</label><input type="number" class="form-control form-control-lg" id="cartones_vendidos" min="0" value="<?= $bingo['cartones_vendidos'] ?>"></div>

                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2"><i class="fas fa-trophy me-2"></i>Premios</h5>
                    </div>

                    <div class="col-12 col-md-6"><label class="form-label fw-semibold">Premio Bingo ($)</label><input type="number" class="form-control form-control-lg" id="premio_bingo" step="0.01" min="0" value="<?= $bingo['premio_bingo'] ?>"></div>

                    <div class="col-12 col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch form-check-lg mb-3">
                            <input class="form-check-input" type="checkbox" id="lleva_lineas" value="1" <?= $bingo['lleva_lineas'] ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold" for="lleva_lineas"><i class="fas fa-grip-lines me-1"></i>Lleva lineas?</label>
                        </div>
                    </div>

                    <div id="lineasOptions" class="row g-3 <?= $bingo['lleva_lineas'] ? '' : 'd-none' ?>">
                        <div class="col-12 col-md-6"><label class="form-label">Cantidad de Lineas</label><input type="number" class="form-control form-control-lg" id="cantidad_lineas" min="1" value="<?= $bingo['cantidad_lineas'] ?>"></div>
                        <div class="col-12 col-md-6"><label class="form-label">Premio por Linea ($)</label><input type="number" class="form-control form-control-lg" id="precio_linea" step="0.01" min="0" value="<?= $bingo['precio_linea'] ?>"></div>
                    </div>

                    <div class="col-12 col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch form-check-lg mb-3">
                            <input class="form-check-input" type="checkbox" id="lleva_cuatro_esquinas" value="1" <?= $bingo['lleva_cuatro_esquinas'] ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold" for="lleva_cuatro_esquinas"><i class="fas fa-border-all me-1"></i>Lleva 4 Esquinas?</label>
                        </div>
                    </div>

                    <div id="cuatroEsquinasOptions" class="row g-3 <?= $bingo['lleva_cuatro_esquinas'] ? '' : 'd-none' ?>">
                        <div class="col-12 col-md-6"><label class="form-label">Premio 4 Esquinas ($)</label><input type="number" class="form-control form-control-lg" id="premio_cuatro_esquinas" step="0.01" min="0" value="<?= $bingo['premio_cuatro_esquinas'] ?>"></div>
                    </div>

                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2"><i class="fas fa-clock me-2"></i>Velocidad del Sorteo</h5>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Velocidad entre numeros</label>
                        <div class="input-group input-group-lg">
                            <input type="range" class="form-range" id="velocidad_segundos" min="1" max="15" value="<?= $bingo['velocidad_segundos'] ?>" step="1">
                            <span class="input-group-text" id="velocidad_label"><?= $bingo['velocidad_segundos'] ?> segundos</span>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2"><i class="fas fa-calculator me-2"></i>Resumen y Ganancia Estimada</h5>
                    </div>

                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-6 col-lg-3"><div class="bg-light rounded p-3 text-center"><small class="text-muted d-block">Total Vendido</small><strong class="h4" id="total_vendido_display">$0</strong></div></div>
                            <div class="col-6 col-lg-3"><div class="bg-light rounded p-3 text-center"><small class="text-muted d-block">Total Premios</small><strong class="h4" id="total_premios_display">$0</strong></div></div>
                            <div class="col-6 col-lg-3"><div class="bg-light rounded p-3 text-center"><small class="text-muted d-block">Ganancia Neta</small><strong class="h4" id="ganancia_display">$0</strong></div></div>
                            <div class="col-6 col-lg-3"><div class="bg-light rounded p-3 text-center"><small class="text-muted d-block">Cartones Totales</small><strong class="h4" id="cartones_totales_display">0</strong></div></div>
                        </div>
                    </div>

                    <input type="hidden" id="ganancia" value="<?= $bingo['ganancia'] ?>">

                    <div class="col-12 mt-4 text-center">
                        <button class="btn btn-primary btn-lg px-5 fw-bold" id="btnActualizarBingo"><i class="fas fa-save me-2"></i>Actualizar Bingo</button>
                        <a href="<?= getBaseUrl() ?>?action=dashboard" class="btn btn-outline-secondary btn-lg px-4 ms-2"><i class="fas fa-times me-2"></i>Cancelar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    function initEditarBingo() {
        var BASE_URL = window.location.href.split('?')[0];
        
        jQuery('#lleva_lineas').on('change', function() {
            jQuery('#lineasOptions').toggleClass('d-none', !jQuery(this).is(':checked'));
            calcularResumen();
        });
        jQuery('#lleva_cuatro_esquinas').on('change', function() {
            jQuery('#cuatroEsquinasOptions').toggleClass('d-none', !jQuery(this).is(':checked'));
            calcularResumen();
        });
        jQuery('#velocidad_segundos').on('input', function() {
            jQuery('#velocidad_label').text(jQuery(this).val() + ' segundos');
        });

        function calcularResumen() {
            var vf = parseFloat(jQuery('#valor_fraccion').val()) || 0;
            var fv = parseInt(jQuery('#fracciones_vendidas').val()) || 0;
            var cv = parseInt(jQuery('#cartones_vendidos').val()) || 0;
            var cpf = parseInt(jQuery('#cartones_por_fraccion').val()) || 0;
            var pci = 0;
            if (cpf > 0 && vf > 0) {
                pci = vf / cpf;
                jQuery('#valor_carton').val('$ ' + pci.toFixed(2));
            } else {
                jQuery('#valor_carton').val('');
            }
            var pb = parseFloat(jQuery('#premio_bingo').val()) || 0;
            var pl = 0, p4 = 0;
            if (jQuery('#lleva_lineas').is(':checked')) {
                pl = (parseInt(jQuery('#cantidad_lineas').val()) || 0) * (parseFloat(jQuery('#precio_linea').val()) || 0);
            }
            if (jQuery('#lleva_cuatro_esquinas').is(':checked')) {
                p4 = parseFloat(jQuery('#premio_cuatro_esquinas').val()) || 0;
            }
            var tV = (vf * fv) + (pci * cv);
            var tP = pb + pl + p4;
            var g = tV - tP;
            jQuery('#total_vendido_display').text('$' + tV.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            jQuery('#total_premios_display').text('$' + tP.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            jQuery('#ganancia_display').text('$' + g.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',')).removeClass('text-danger text-success').addClass(g < 0 ? 'text-danger' : 'text-success');
            jQuery('#cartones_totales_display').text((fv * cpf) + cv);
            jQuery('#ganancia').val(g.toFixed(2));
        }

        jQuery('#valor_fraccion, #fracciones_vendidas, #cartones_vendidos, #cartones_por_fraccion, #premio_bingo, #cantidad_lineas, #precio_linea, #premio_cuatro_esquinas').on('input change', calcularResumen);
        setTimeout(calcularResumen, 100);

        var enviando = false;
        jQuery('#btnActualizarBingo').on('click', function() {
            if (enviando) return;
            if ((parseFloat(jQuery('#ganancia').val()) || 0) < 0) {
                Swal.fire({icon: 'error', title: 'Ganancia negativa', text: 'Los premios superan el total vendido.'});
                return;
            }
            enviando = true;
            var btn = jQuery(this).addClass('disabled').html('<span class=\"spinner-border spinner-border-sm me-2\"></span>Actualizando...');
            jQuery.ajax({
                url: BASE_URL + '?action=actualizar_bingo',
                method: 'POST',
                data: {
                    id_bingo: jQuery('#id_bingo_hidden').val(),
                    id_tipo_bingo: jQuery('#id_tipo_bingo').val(),
                    cartones_por_fraccion: jQuery('#cartones_por_fraccion').val(),
                    valor_fraccion: jQuery('#valor_fraccion').val(),
                    fracciones_vendidas: jQuery('#fracciones_vendidas').val(),
                    cartones_vendidos: jQuery('#cartones_vendidos').val(),
                    premio_bingo: jQuery('#premio_bingo').val(),
                    lleva_lineas: jQuery('#lleva_lineas').is(':checked') ? '1' : '0',
                    cantidad_lineas: jQuery('#cantidad_lineas').val() || '0',
                    precio_linea: jQuery('#precio_linea').val() || '0',
                    lleva_cuatro_esquinas: jQuery('#lleva_cuatro_esquinas').is(':checked') ? '1' : '0',
                    premio_cuatro_esquinas: jQuery('#premio_cuatro_esquinas').val() || '0',
                    velocidad_segundos: jQuery('#velocidad_segundos').val(),
                    ganancia: jQuery('#ganancia').val()
                },
                dataType: 'json',
                success: function(r) {
                    if (r.success) {
                        Swal.fire({icon: 'success', title: 'Actualizado!', text: r.message, timer: 2000}).then(function() {
                            window.location.href = '<?= getBaseUrl() ?>?action=dashboard';
                        });
                    } else {
                        Swal.fire({icon: 'error', title: 'Error', text: r.message});
                        enviando = false;
                        btn.removeClass('disabled').html('<i class=\"fas fa-save me-2\"></i>Actualizar Bingo');
                    }
                },
                error: function() {
                    Swal.fire({icon: 'error', title: 'Error', text: 'Error del servidor'});
                    enviando = false;
                    btn.removeClass('disabled').html('<i class=\"fas fa-save me-2\"></i>Actualizar Bingo');
                }
            });
        });
    }
    jQuery(document).ready(initEditarBingo);
    </script>
</body>
</html>
