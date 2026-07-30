<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Jugar #<?= $bingo['id_bingo'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetAdmin('assets/css/style.css') ?>">
    <style>
        :root {
            --primary: #28a745;
            --primary-dark: #1e7e34;
        }
        body { background: #f0f2f5; font-family: 'Nunito', sans-serif; }
        
        .bingo-info-card {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .bingo-info-card h2 { font-weight: 800; margin-bottom: 5px; }
        .bingo-info-card .badge-info { background: rgba(255,255,255,0.2); color: white; }
        .bingo-info-card .stat-box {
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 10px;
            text-align: center;
        }
        .bingo-info-card .stat-box .num { font-size: 1.5rem; font-weight: 800; }
        .bingo-info-card .stat-box .label { font-size: 0.75rem; opacity: 0.9; }

        .numero-actual-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
            margin-bottom: 20px;
        }
        .numero-actual {
            font-size: 6rem;
            font-weight: 900;
            color: var(--primary);
            line-height: 1;
            transition: all 0.3s ease;
        }
        .numero-actual.tipo-opuesto {
            color: #dc3545;
        }
        .numero-actual-label {
            font-size: 1rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .controles {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        .controles .btn {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 700;
        }

        .tablero {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 20px;
        }
        .tablero-grid {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 6px;
        }
        .tablero-numero {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 8px;
            background: #f8f9fa;
            color: #495057;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: default;
        }
        .tablero-numero.sorteado {
            background: var(--primary);
            color: white;
            border-color: var(--primary-dark);
            transform: scale(0.95);
        }
        .tablero-numero.sorteado-opuesto {
            background: #dc3545;
            color: white;
            border-color: #a71d2a;
            transform: scale(0.95);
        }
        .tablero-numero.ultimo-sorteado {
            animation: pulse 0.6s ease;
        }

        @keyframes pulse {
            0% { transform: scale(1.2); }
            50% { transform: scale(1.1); }
            100% { transform: scale(0.95); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp 0.5s ease; }

        .ultimos-numeros {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 15px;
            max-height: 400px;
            overflow-y: auto;
        }
        .ultimos-numeros .num-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.9rem;
            margin: 3px;
            background: #e9ecef;
        }
        .ultimos-numeros .num-item.normal { background: var(--primary); color: white; }
        .ultimos-numeros .num-item.opuesto { background: #dc3545; color: white; }

        .countdown-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .countdown-number {
            font-size: 15rem;
            font-weight: 900;
            color: white;
            animation: countPulse 1s ease;
        }
        @keyframes countPulse {
            0% { transform: scale(2); opacity: 0; }
            50% { transform: scale(1); opacity: 1; }
            100% { transform: scale(0.8); opacity: 0.8; }
        }
    </style>
</head>
<body>

    <div class="bingo-info-card m-3">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h2><i class="fas fa-dice-d6 me-2"></i>Bingo #<?= $bingo['id_bingo'] ?></h2>
                <span class="badge badge-info me-2"><?= ucfirst($bingo['nombre_tipo']) ?></span>
                <?php if ($bingo['lleva_lineas']): ?>
                    <span class="badge badge-info me-2"><i class="fas fa-grip-lines me-1"></i><?= $bingo['cantidad_lineas'] ?> líneas x $<?= number_format($bingo['precio_linea'], 0) ?></span>
                <?php endif; ?>
                <?php if ($bingo['lleva_cuatro_esquinas']): ?>
                    <span class="badge badge-info"><i class="fas fa-border-all me-1"></i>4 Esquinas $<?= number_format($bingo['premio_cuatro_esquinas'], 0) ?></span>
                <?php endif; ?>
            </div>
            <a href="<?= baseUrlAdmin() ?>?action=bingos" class="btn btn-outline-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Salir
            </a>
        </div>
        <div class="row g-2">
            <div class="col-4 col-md-2">
                <div class="stat-box">
                    <div class="num">$<?= number_format($bingo['premio_bingo'], 0) ?></div>
                    <div class="label">Premio Bingo</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="stat-box">
                    <div class="num">$<?= number_format($bingo['valor_fraccion'], 0) ?></div>
                    <div class="label">Fracción</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="stat-box">
                    <div class="num"><?= $bingo['cartones_por_fraccion'] ?></div>
                    <div class="label">Cartones x Fracción</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num" id="totalSorteados"><?= count($numeros_array) ?></div>
                    <div class="label">Números Sorteados</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num" id="restantesNumeros"><?= 90 - count($numeros_array) ?></div>
                    <div class="label">Restantes</div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-3">
        <div class="row g-3">
            <div class="col-12 col-lg-9">
                <div class="numero-actual-container fade-in-up">
                    <div class="numero-actual" id="numeroActual">--</div>
                    <div class="numero-actual-label" id="numeroActualLabel">Esperando inicio...</div>
                </div>

                <div class="controles d-flex justify-content-center gap-3 flex-wrap">
                    <button class="btn btn-success btn-lg" id="btnPlay">
                        <i class="fas fa-play me-2"></i>Iniciar Sorteo
                    </button>
                    <button class="btn btn-warning btn-lg d-none" id="btnPausa">
                        <i class="fas fa-pause me-2"></i>Pausar
                    </button>
                    <button class="btn btn-danger btn-lg" id="btnDetener">
                        <i class="fas fa-stop me-2"></i>Finalizar
                    </button>
                </div>

                <div class="tablero">
                    <div class="tablero-grid" id="tableroGrid"></div>
                </div>
            </div>

            <div class="col-12 col-lg-3">
                <div class="ultimos-numeros">
                    <h6 class="fw-bold mb-3"><i class="fas fa-history me-1"></i>Últimos números</h6>
                    <div id="listaUltimosNumeros">
                        <p class="text-muted small mb-0">Aún no hay números sorteados</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    // ============================================================
    // CONSTANTES DEL BINGO
    // ============================================================
    const BINGO_ID = <?= $bingo['id_bingo'] ?>;
    const NOMBRE_TIPO = '<?= strtolower($bingo['nombre_tipo']) ?>';
    const ES_BINGO_LOCO = (NOMBRE_TIPO === 'loco');
    const VELOCIDAD_MS = <?= $bingo['velocidad_segundos'] ?> * 1000;
    const ESTADO_INICIAL = <?= $bingo['estado'] ?>;
    const BASE_URL = window.location.href.split('?')[0];

    // ============================================================
    // VARIABLES GLOBALES
    // ============================================================
    let numerosDisponibles = [];   // Array de OBJETOS {numero, opuesto}
    let numerosSorteados = [];     // Array simple [1, 2, 3...]
    let bancoNumeros = [];         // Datos completos del banco (para buscar opuestos)
    let timerSorteo = null;
    let timerAudio = null;
    let enCurso = false;
    let pausado = false;
    let procesando = false;        // Para evitar solapamiento de sorteos

    // ============================================================
    // INICIALIZAR TABLERO (1-90)
    // ============================================================
    function inicializarTablero() {
        $('#tableroGrid').empty();
        for (let i = 1; i <= 90; i++) {
            $('#tableroGrid').append('<div class="tablero-numero" data-numero="' + i + '">' + i + '</div>');
        }
    }

    // ============================================================
    // INICIALIZAR ARRAY DE NÚMEROS DISPONIBLES
    // Se llena con banco_de_numeros y se restan los ya sorteados
    // ============================================================
    function inicializarArrayNumeros(banco, sorteados) {
        bancoNumeros = banco || [];
        numerosSorteados = sorteados || [];
        
        // Crear array disponible: todos los números del banco
        numerosDisponibles = [];
        banco.forEach(function(item) {
            // Si NO está en sorteados, lo agregamos
            if (numerosSorteados.indexOf(item.numero) === -1) {
                numerosDisponibles.push({
                    numero: item.numero,
                    opuesto: item.opuesto
                });
            }
        });
    }

    // ============================================================
    // SORTEAR NÚMERO DESDE JS (Math.random sobre el array disponible)
    // ============================================================
    function sortearNumeroJS() {
        if (numerosDisponibles.length === 0) return null;
        
        // Elegir índice aleatorio
        const indice = Math.floor(Math.random() * numerosDisponibles.length);
        const elegido = numerosDisponibles[indice];
        
        // Eliminar del array disponible
        numerosDisponibles.splice(indice, 1);
        
        let resultados = [{
            numero: elegido.numero,
            opuesto: null // El opuesto se buscará después
        }];
        
        // Si es bingo loco y el número TIENE opuesto (no null), también lo sorteamos
        if (ES_BINGO_LOCO && elegido.opuesto !== null && elegido.opuesto !== undefined) {
            const opuestoVal = parseInt(elegido.opuesto);
            
            // Buscar en disponibles
            const idxOp = numerosDisponibles.findIndex(function(item) {
                return item.numero === opuestoVal;
            });
            
            if (idxOp !== -1) {
                // Eliminar opuesto del array disponible
                numerosDisponibles.splice(idxOp, 1);
                resultados.push({
                    numero: opuestoVal,
                    opuesto: null
                });
            }
        }
        
        return resultados;
    }

    // ============================================================
    // PROCESAR UN CICLO COMPLETO DE SORTEO
    // ============================================================
    function procesarCiclo() {
        if (pausado || !enCurso || procesando) return;
        if (numerosDisponibles.length === 0) {
            enCurso = false;
            $('#btnPlay').removeClass('d-none').html('<i class="fas fa-play me-2"></i>Iniciar');
            $('#btnPausa').addClass('d-none');
            $('#numeroActualLabel').text('🎯 Todos los números han salido');
            return;
        }
        
        procesando = true;
        
        // 1. Sortear desde JS
        const resultado = sortearNumeroJS();
        if (!resultado) {
            procesando = false;
            return;
        }
        
        // 2. Guardar en BD
        guardarNumerosEnBD(resultado).done(function(resp) {
            if (resp.success) {
                // 3. Mostrar los números secuencialmente
                mostrarNumerosSecuencial(resultado, function() {
                    procesando = false;
                    // Programar siguiente ciclo
                    timerSorteo = setTimeout(procesarCiclo, VELOCIDAD_MS);
                });
            } else {
                procesando = false;
                // Reintentar
                timerSorteo = setTimeout(procesarCiclo, 2000);
            }
        }).fail(function() {
            procesando = false;
            timerSorteo = setTimeout(procesarCiclo, 2000);
        });
    }

    // ============================================================
    // MOSTRAR NÚMEROS SECUENCIALMENTE (con audio y marcas)
    // ============================================================
    function mostrarNumerosSecuencial(numeros, callback) {
        let index = 0;
        const total = numeros.length;
        
        function mostrarSiguiente() {
            if (index >= total) {
                if (callback) callback();
                return;
            }
            
            const item = numeros[index];
            const num = item.numero;
            const esOpuesto = (ES_BINGO_LOCO && index > 0); // Primer número es normal, segundo es opuesto
            
            // Mostrar número grande
            mostrarNumeroActual(num, esOpuesto ? 'opuesto' : 'normal');
            
            // Marcar en el tablero
            const celda = $('.tablero-numero[data-numero="' + num + '"]');
            celda.addClass('ultimo-sorteado');
            if (esOpuesto) {
                celda.addClass('sorteado-opuesto');
            } else {
                celda.addClass('sorteado');
            }
            
            // Agregar a sorteados
            numerosSorteados.push(num);
            
            // Actualizar contadores
            $('#totalSorteados').text(numerosSorteados.length);
            $('#restantesNumeros').text(numerosDisponibles.length);
            
            // Reproducir audio y esperar a que termine
            reproducirAudio(num, function() {
                // Agregar a la lista de últimos
                const itemHtml = '<span class="num-item ' + (esOpuesto ? 'opuesto' : 'normal') + '">' + num + '</span>';
                const lista = $('#listaUltimosNumeros');
                if (lista.find('p').length) lista.empty();
                lista.prepend(itemHtml);
                if (lista.children().length > 30) {
                    lista.children().last().remove();
                }
                
                // Pasar al siguiente después de 1.2 segundos
                index++;
                setTimeout(mostrarSiguiente, 1200);
            });
        }
        
        mostrarSiguiente();
    }

    // ============================================================
    // FUNCIONES AUXILIARES
    // ============================================================
    function mostrarNumeroActual(numero, tipo) {
        const el = $('#numeroActual');
        const label = $('#numeroActualLabel');
        el.removeClass('tipo-opuesto');
        el.text(numero);
        if (tipo === 'opuesto') {
            el.addClass('tipo-opuesto');
            label.text('⚡ Número Opuesto (Bingo Loco)');
        } else {
            label.text('Último número sorteado');
        }
        el.parent().removeClass('fade-in-up');
        void el.parent()[0].offsetWidth;
        el.parent().addClass('fade-in-up');
    }

    function reproducirAudio(numero, callback) {
        const audio = new Audio(BASE_URL + 'assets/audios_bingo/' + numero + '.mp3');
        audio.onended = function() {
            if (callback) callback();
        };
        audio.onerror = function() {
            // Si falla el audio, continuar después de 300ms
            if (callback) setTimeout(callback, 300);
        };
        audio.play().catch(function() {
            // Si no se puede reproducir, continuar
            if (callback) setTimeout(callback, 300);
        });
    }

    function guardarNumerosEnBD(numeros) {
        return $.ajax({
            url: BASE_URL + '?action=api_sortear',
            method: 'POST',
            data: { 
                id_bingo: BINGO_ID, 
                numeros: JSON.stringify(numeros)
            },
            dataType: 'json'
        });
    }

    function cambiarEstado(estado) {
        return $.ajax({
            url: BASE_URL + '?action=api_estado',
            method: 'POST',
            data: { id_bingo: BINGO_ID, estado: estado },
            dataType: 'json'
        });
    }

    function cargarEstadoBingo() {
        return $.ajax({
            url: BASE_URL + '?action=api_bingo&id=' + BINGO_ID,
            method: 'GET',
            dataType: 'json'
        });
    }

    function contarRegresivo(callback) {
        let count = 3;
        const overlay = $('<div class="countdown-overlay"><div class="countdown-number">3</div></div>');
        $('body').append(overlay);
        const interval = setInterval(function() {
            count--;
            if (count > 0) {
                overlay.find('.countdown-number').text(count);
            } else if (count === 0) {
                overlay.find('.countdown-number').text('¡GO!').css('color', '#28a745');
            } else {
                clearInterval(interval);
                overlay.remove();
                if (callback) callback();
            }
        }, 800);
    }

    // ============================================================
    // EVENTOS DE BOTONES
    // ============================================================
    $('#btnPlay').on('click', function() {
        const btn = $(this);
        
        if (ESTADO_INICIAL === 3) { 
            Swal.fire({ icon: 'warning', title: 'Bingo finalizado', text: 'Este bingo ya está finalizado.' });
            return; 
        }
        
        if (enCurso && pausado) {
            // REANUDAR - después de una pausa
            pausado = false;
            btn.addClass('d-none');
            $('#btnPausa').removeClass('d-none');
            $('#numeroActualLabel').text('▶ Reanudado');
            procesarCiclo();
            return;
        }

        // Si ya había números sorteados (estado 2) y no estamos en curso, es reanudación
        if (numerosSorteados.length > 0 && !enCurso) {
            enCurso = true;
            pausado = false;
            procesando = false;
            btn.addClass('d-none');
            $('#btnPausa').removeClass('d-none');
            $('#numeroActualLabel').text('🎲 Reanudando sorteo...');
            procesarCiclo();
            return;
        }

        // PRIMERA VEZ (sin números sorteados)
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Preparando...');
        
        contarRegresivo(function() {
            enCurso = true;
            pausado = false;
            procesando = false;
            btn.addClass('d-none');
            $('#btnPausa').removeClass('d-none');
            $('#numeroActualLabel').text('🎲 Sorteando...');
            cambiarEstado(2);
            procesarCiclo();
        });
    });

    $('#btnPausa').on('click', function() {
        pausado = true;
        $(this).addClass('d-none');
        $('#btnPlay').removeClass('d-none').html('<i class="fas fa-play me-2"></i>Reanudar');
        $('#numeroActualLabel').text('⏸ Pausado');
        if (timerSorteo) { clearTimeout(timerSorteo); timerSorteo = null; }
    });

    $('#btnDetener').on('click', function() {
        Swal.fire({
            title: '¿Finalizar bingo?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-check me-1"></i>Sí, finalizar',
            cancelButtonText: '<i class="fas fa-times me-1"></i>Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                pausado = true; enCurso = false; procesando = false;
                if (timerSorteo) { clearTimeout(timerSorteo); timerSorteo = null; }
                cambiarEstado(3).done(function() {
                    $('#btnPlay').addClass('d-none');
                    $('#btnPausa').addClass('d-none');
                    $('#btnDetener').prop('disabled', true);
                    $('#numeroActualLabel').text('🏁 Bingo finalizado');
                    Swal.fire({
                        icon: 'success',
                        title: 'Bingo finalizado',
                        text: 'El bingo #' + BINGO_ID + ' ha sido finalizado correctamente.',
                        confirmButtonColor: '#28a745'
                    });
                });
            }
        });
    });

    // ============================================================
    // INICIALIZAR TODO AL CARGAR
    // ============================================================
    $(document).ready(function() {
        inicializarTablero();
        
        // Cargar estado desde BD
        cargarEstadoBingo().done(function(data) {
            if (data.success) {
                const banco = data.banco_numeros || [];
                const sorteados = data.numeros_sorteados || [];
                const estado = data.estado;
                
                // Inicializar array de disponibles usando el banco
                inicializarArrayNumeros(banco, sorteados);
                
                // Marcar sorteados en el tablero
                sorteados.forEach(function(num) {
                    $('.tablero-numero[data-numero="' + num + '"]').addClass('sorteado');
                });
                
                // Actualizar contadores
                $('#totalSorteados').text(sorteados.length);
                $('#restantesNumeros').text(numerosDisponibles.length);
                
                // Mostrar últimos números
                if (sorteados.length > 0) {
                    let html = '';
                    const start = Math.max(0, sorteados.length - 30);
                    for (let i = sorteados.length - 1; i >= start; i--) {
                        html += '<span class="num-item normal">' + sorteados[i] + '</span>';
                    }
                    $('#listaUltimosNumeros').html(html);
                    mostrarNumeroActual(sorteados[sorteados.length - 1], 'normal');
                }
                
                // Configurar según estado
                if (estado === 2) {
                    $('#btnPlay').html('<i class="fas fa-play me-2"></i>Reanudar');
                    $('#numeroActualLabel').text('⏸ En pausa');
                } else if (estado === 3) {
                    $('#btnPlay').addClass('d-none');
                    $('#btnDetener').prop('disabled', true);
                    $('#numeroActualLabel').text('🏁 Bingo finalizado');
                }
            }
        });
    });
    </script>
</body>
</html>
