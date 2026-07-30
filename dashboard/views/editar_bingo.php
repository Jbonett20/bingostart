<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Nuevo Bingo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
    <!-- Navbar -->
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
                            <li><a class="dropdown-item" href="<?= getBaseUrl() ?>?action=dashboard">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= getBaseUrl() ?>?action=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Nuevo Bingo</li>
                    </ol>
                </nav>
                <h2 class="fw-bold"><i class="fas fa-plus-circle me-2"></i>Crear Nuevo Bingo</h2>
                <p class="text-muted">Configura todos los parámetros del bingo</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div id="formNuevoBingo" class="row g-4">

                    <!-- ===== SECCIÓN 1: TIPO Y CARTONES ===== -->
                    <div class="col-12">
                        <h5 class="fw-bold text-primary border-bottom pb-2">
                            <i class="fas fa-dice me-2"></i>Configuración del Bingo
                        </h5>
                    </div>

                    <!-- Tipo de Bingo -->
                    <div class="col-12 col-md-6">
                        <label for="id_tipo_bingo" class="form-label fw-semibold">Tipo de Bingo</label>
                        <select class="form-select form-select-lg" id="id_tipo_bingo" name="id_tipo_bingo" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($tipos_bingo as $tipo): ?>
                                <option value="<?= $tipo['id_tipo_bingo'] ?>"><?= htmlspecialchars(ucfirst($tipo['nombre_tipo'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Selecciona el tipo de bingo</div>
                    </div>

                    <!-- Cartones por fracción -->
                    <div class="col-12 col-md-6">
                        <label for="cartones_por_fraccion" class="form-label fw-semibold">Cartones por Fracción</label>
                        <select class="form-select form-select-lg" id="cartones_por_fraccion" name="cartones_por_fraccion" required>
                            <option value="">Seleccione...</option>
                            <?php for ($i = 2; $i <= 8; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> cartones</option>
                            <?php endfor; ?>
                        </select>
                        <div class="form-text">¿Cuántos cartones tendrá cada fracción?</div>
                        <div class="invalid-feedback">Selecciona los cartones por fracción</div>
                    </div>

                    <!-- ===== SECCIÓN 2: PRECIOS Y VENTAS ===== -->
                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2">
                            <i class="fas fa-dollar-sign me-2"></i>Precios y Ventas
                        </h5>
                    </div>

                    <!-- Valor fracción -->
                    <div class="col-12 col-md-4">
                        <label for="valor_fraccion" class="form-label fw-semibold">Valor de la Fracción ($)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="valor_fraccion" name="valor_fraccion" 
                                   step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        <div class="invalid-feedback">Ingresa el valor de la fracción</div>
                    </div>

                    <!-- Valor del cartón individual (solo lectura) -->
                    <div class="col-12 col-md-4">
                        <label for="valor_carton" class="form-label fw-semibold">Valor del Cartón Individual</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">$</span>
                            <input type="text" class="form-control" id="valor_carton" readonly
                                   placeholder="0.00" style="background:#f0f0f0; font-weight:700;">
                        </div>
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Se calcula automáticamente: <strong id="formula_carton">(Valor Fracción ÷ Cartones por Fracción)</strong>
                        </div>
                    </div>

                    <!-- Fracciones ve
                    ndidas -->
                    <div class="col-12 col-md-4">
                        <label for="fracciones_vendidas" class="form-label fw-semibold">Fracciones Vendidas</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text"><i class="fas fa-ticket-alt"></i></span>
                            <input type="number" class="form-control" id="fracciones_vendidas" name="fracciones_vendidas" 
                                   min="0" placeholder="0" required>
                        </div>
                        <div class="invalid-feedback">Ingresa las fracciones vendidas</div>
                    </div>

                    <!-- Cartones vendidos sueltos -->
                    <div class="col-12 col-md-4">
                        <label for="cartones_vendidos" class="form-label fw-semibold">Cartones Sueltos Vendidos</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text"><i class="fas fa-clipboard-list"></i></span>
                            <input type="number" class="form-control" id="cartones_vendidos" name="cartones_vendidos" 
                                   min="0" placeholder="0" value="0">
                        </div>
                        <div class="form-text">Cartones individuales vendidos aparte</div>
                    </div>

                    <!-- ===== SECCIÓN 3: PREMIOS ===== -->
                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2">
                            <i class="fas fa-trophy me-2"></i>Premios
                        </h5>
                    </div>

                    <!-- Premio Bingo -->
                    <div class="col-12 col-md-6">
                        <label for="premio_bingo" class="form-label fw-semibold">Premio del Bingo ($)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="premio_bingo" name="premio_bingo" 
                                   step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        <div class="invalid-feedback">Ingresa el premio del bingo</div>
                    </div>

                    <!-- Lleva líneas -->
                    <div class="col-12 col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch form-check-lg mb-3">
                            <input class="form-check-input" type="checkbox" id="lleva_lineas" name="lleva_lineas" value="1">
                            <label class="form-check-label fw-semibold" for="lleva_lineas">
                                <i class="fas fa-grip-lines me-1"></i>¿Lleva líneas?
                            </label>
                        </div>
                    </div>

                    <!-- Opciones de líneas (oculto por default) -->
                    <div id="lineasOptions" class="row g-3 d-none">
                        <div class="col-12 col-md-6">
                            <label for="cantidad_lineas" class="form-label">Cantidad de Líneas</label>
                            <input type="number" class="form-control form-control-lg" id="cantidad_lineas" 
                                   name="cantidad_lineas" min="1" placeholder="Ej: 3">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="precio_linea" class="form-label">Premio por Línea ($)</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="precio_linea" name="precio_linea" 
                                       step="0.01" min="0" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <!-- 4 Esquinas -->
                    <div class="col-12 col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch form-check-lg mb-3">
                            <input class="form-check-input" type="checkbox" id="lleva_cuatro_esquinas" name="lleva_cuatro_esquinas" value="1">
                            <label class="form-check-label fw-semibold" for="lleva_cuatro_esquinas">
                                <i class="fas fa-border-all me-1"></i>¿Lleva 4 Esquinas?
                            </label>
                        </div>
                    </div>

                    <!-- Premio 4 esquinas (oculto) -->
                    <div id="cuatroEsquinasOptions" class="row g-3 d-none">
                        <div class="col-12 col-md-6">
                            <label for="premio_cuatro_esquinas" class="form-label">Premio 4 Esquinas ($)</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="premio_cuatro_esquinas" 
                                       name="premio_cuatro_esquinas" step="0.01" min="0" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <!-- ===== SECCIÓN 4: VELOCIDAD ===== -->
                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2">
                            <i class="fas fa-clock me-2"></i>Velocidad del Sorteo
                        </h5>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="velocidad_segundos" class="form-label fw-semibold">Velocidad entre números</label>
                        <div class="input-group input-group-lg">
                            <input type="range" class="form-range" id="velocidad_segundos" name="velocidad_segundos"
                                   min="1" max="15" value="5" step="1">
                            <span class="input-group-text" id="velocidad_label">5 segundos</span>
                        </div>
                        <div class="form-text">Tiempo entre cada número sorteado (1-15 segundos)</div>
                    </div>

                    <!-- ===== SECCIÓN 5: GANANCIA ESTIMADA ===== -->
                    <div class="col-12 mt-4">
                        <h5 class="fw-bold text-primary border-bottom pb-2">
                            <i class="fas fa-calculator me-2"></i>Resumen y Ganancia Estimada
                        </h5>
                    </div>

                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="bg-light rounded p-3 text-center">
                                    <small class="text-muted d-block">Total Vendido</small>
                                    <strong class="h4" id="total_vendido_display">$0</strong>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="bg-light rounded p-3 text-center">
                                    <small class="text-muted d-block">Total Premios</small>
                                    <strong class="h4" id="total_premios_display">$0</strong>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="bg-light rounded p-3 text-center">
                                    <small class="text-muted d-block">Ganancia Neta</small>
                                    <strong class="h4 text-success" id="ganancia_display">$0</strong>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="bg-light rounded p-3 text-center">
                                    <small class="text-muted d-block">Cartones Totales</small>
                                    <strong class="h4" id="cartones_totales_display">0</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campo oculto para ganancia calculada -->
                    <input type="hidden" id="ganancia" name="ganancia" value="0">

                    <!-- Botón submit -->
                    <div class="col-12 mt-4 text-center">
                        <a href="javascript:void(0)" class="btn btn-primary btn-lg px-5 fw-bold" id="btnCrearBingo">
                            <i class="fas fa-save me-2"></i>Crear Bingo
                        </a>
                        <a href="<?= getBaseUrl() ?>?action=dashboard" class="btn btn-outline-secondary btn-lg px-4 ms-2">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= asset('js/main.js') ?>"></script>
    <script>
    $(document).ready(function() {

        // Crear botón dinámicamente para evitar precargas accidentales
        $('#btnContainer').html('<button type="button" class="btn btn-primary btn-lg px-5 fw-bold" id="btnCrearBingo"><i class="fas fa-save me-2"></i>Crear Bingo</button>');

        // === MOSTRAR/OCULTAR OPCIONES DE LÍNEAS ===
        $('#lleva_lineas').on('change', function() {
            if ($(this).is(':checked')) {
                $('#lineasOptions').removeClass('d-none').addClass('animate__animated animate__fadeIn');
                $('#cantidad_lineas').prop('required', true);
                $('#precio_linea').prop('required', true);
            } else {
                $('#lineasOptions').addClass('d-none');
                $('#cantidad_lineas').prop('required', false).val('');
                $('#precio_linea').prop('required', false).val('');
            }
            calcularResumen();
        });

        // === MOSTRAR/OCULTAR OPCIONES DE 4 ESQUINAS ===
        $('#lleva_cuatro_esquinas').on('change', function() {
            if ($(this).is(':checked')) {
                $('#cuatroEsquinasOptions').removeClass('d-none').addClass('animate__animated animate__fadeIn');
                $('#premio_cuatro_esquinas').prop('required', true);
            } else {
                $('#cuatroEsquinasOptions').addClass('d-none');
                $('#premio_cuatro_esquinas').prop('required', false).val('');
            }
            calcularResumen();
        });

        // === SLIDER DE VELOCIDAD ===
        $('#velocidad_segundos').on('input', function() {
            const val = $(this).val();
            $('#velocidad_label').text(val + ' segundos');
        });

        // === CALCULAR RESUMEN EN TIEMPO REAL ===
        function calcularResumen() {
            const valorFraccion = parseFloat($('#valor_fraccion').val()) || 0;
            const fraccionesVendidas = parseInt($('#fracciones_vendidas').val()) || 0;
            const cartonesVendidos = parseInt($('#cartones_vendidos').val()) || 0;
            const cartonesPorFraccion = parseInt($('#cartones_por_fraccion').val()) || 0;

            // CALCULAR VALOR DEL CARTÓN INDIVIDUAL (solo lectura)
            let precioCartonIndividual = 0;
            if (cartonesPorFraccion > 0 && valorFraccion > 0) {
                precioCartonIndividual = valorFraccion / cartonesPorFraccion;
                $('#valor_carton').val('$ ' + precioCartonIndividual.toFixed(2));
            } else {
                $('#valor_carton').val('');
            }

            const premioBingo = parseFloat($('#premio_bingo').val()) || 0;
            
            let premioLineas = 0;
            if ($('#lleva_lineas').is(':checked')) {
                const cantLineas = parseInt($('#cantidad_lineas').val()) || 0;
                const precioLinea = parseFloat($('#precio_linea').val()) || 0;
                premioLineas = cantLineas * precioLinea;
            }

            let premio4Esquinas = 0;
            if ($('#lleva_cuatro_esquinas').is(':checked')) {
                premio4Esquinas = parseFloat($('#premio_cuatro_esquinas').val()) || 0;
            }

            // Calcular total vendido
            const totalFracciones = valorFraccion * fraccionesVendidas;
            const totalCartonesSueltos = precioCartonIndividual * cartonesVendidos;
            const totalVendido = totalFracciones + totalCartonesSueltos;

            // Total premios
            const totalPremios = premioBingo + premioLineas + premio4Esquinas;

            // Ganancia neta
            const ganancia = totalVendido - totalPremios;

            // Cartones totales
            const cartonesTotales = (fraccionesVendidas * cartonesPorFraccion) + cartonesVendidos;

            // Actualizar displays
            $('#total_vendido_display').text('$' + totalVendido.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            $('#total_premios_display').text('$' + totalPremios.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            $('#ganancia_display').text('$' + ganancia.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            $('#cartones_totales_display').text(cartonesTotales);

            // Si la ganancia es negativa, mostrar en rojo
            if (ganancia < 0) {
                $('#ganancia_display').removeClass('text-success').addClass('text-danger');
            } else {
                $('#ganancia_display').removeClass('text-danger').addClass('text-success');
            }

            // Asignar al campo oculto
            $('#ganancia').val(ganancia.toFixed(2));
        }

        // Eventos para recalcular
        $('#valor_fraccion, #fracciones_vendidas, #cartones_vendidos, #cartones_por_fraccion, #premio_bingo, #cantidad_lineas, #precio_linea, #premio_cuatro_esquinas').on('input change', function() {
            calcularResumen();
        });

        // Forzar cálculo inicial cuando cambia cartones_por_fraccion o valor_fraccion (para el valor del cartón)
        $('#cartones_por_fraccion').on('change', function() {
            calcularResumen();
        });

        // === ENVÍO DEL FORMULARIO - SIN DOBLE PETICIÓN ===
        let enviando = false;
        
        $('#btnCrearBingo').on('click', function(ev) {
            ev.preventDefault();
            
            // Evitar ejecución múltiple
            if (enviando) return;
            
            // Validación manual de campos requeridos
            const requiredFields = ['id_tipo_bingo', 'cartones_por_fraccion', 'valor_fraccion', 'fracciones_vendidas', 'premio_bingo'];
            let valid = true;
            requiredFields.forEach(function(id) {
                const el = document.getElementById(id);
                if (!el.value || el.value === '') {
                    el.classList.add('is-invalid');
                    valid = false;
                } else {
                    el.classList.remove('is-invalid');
                    el.classList.add('is-valid');
                }
            });

            if (!valid) {
                Swal.fire({ icon: 'warning', title: 'Campos incompletos', text: 'Completa todos los campos obligatorios.' });
                return;
            }

            // Verificar ganancia
            const gananciaVal = parseFloat($('#ganancia').val()) || 0;
            if (gananciaVal < 0) {
                Swal.fire({ icon: 'error', title: 'Ganancia negativa', text: 'Los premios superan el total vendido.' });
                return;
            }

            // Marcar como enviando y deshabilitar
            enviando = true;
            const btn = $(this);
            btn.addClass('disabled').html('<span class="spinner-border spinner-border-sm me-2"></span>Creando...');

            // Recoger datos manualmente (sin form)
            const data = {
                action: 'guardar_bingo',
                id_tipo_bingo: $('#id_tipo_bingo').val(),
                cartones_por_fraccion: $('#cartones_por_fraccion').val(),
                valor_fraccion: $('#valor_fraccion').val(),
                fracciones_vendidas: $('#fracciones_vendidas').val(),
                cartones_vendidos: $('#cartones_vendidos').val(),
                premio_bingo: $('#premio_bingo').val(),
                lleva_lineas: $('#lleva_lineas').is(':checked') ? '1' : '0',
                cantidad_lineas: $('#cantidad_lineas').val() || '0',
                precio_linea: $('#precio_linea').val() || '0',
                lleva_cuatro_esquinas: $('#lleva_cuatro_esquinas').is(':checked') ? '1' : '0',
                premio_cuatro_esquinas: $('#premio_cuatro_esquinas').val() || '0',
                velocidad_segundos: $('#velocidad_segundos').val(),
                ganancia: $('#ganancia').val()
            };

            // Enviar por AJAX - usando la URL base de la página actual
            const baseUrl = window.location.href.split('?')[0];
            $.ajax({
                url: baseUrl + '?action=guardar_bingo',
                method: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Bingo creado!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: true
                        }).then(() => {
                            window.location.href = '<?= getBaseUrl() ?>?action=dashboard';
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: response.message });
                        enviando = false;
                        btn.removeClass('disabled').html('<i class="fas fa-save me-2"></i>Crear Bingo');
                    }
                },
                error: function(xhr) {
                    let msg = 'Error del servidor';
                    try { const r = JSON.parse(xhr.responseText); if (r.message) msg = r.message; } catch(e) {}
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                    enviando = false;
                    btn.removeClass('disabled').html('<i class="fas fa-save me-2"></i>Crear Bingo');
                }
            });
        });

    });
    </script>
</body>
</html>
