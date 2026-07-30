/**
 * BingoStart - Dashboard Administrativo
 * Funciones JavaScript / jQuery
 */

$(document).ready(function() {

    // === TOGGLE PASSWORD ===
    $('.toggle-password').on('click', function() {
        const input = $(this).closest('.input-group').find('input');
        const icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // === LOGIN VIA AJAX ===
    $('#formLogin').on('submit', function(e) {
        e.preventDefault();
        
        // Validación Bootstrap
        if (!this.checkValidity()) {
            $(this).addClass('was-validated');
            return;
        }

        const btn = $('#btnLogin');
        const errorDiv = $('#loginError');
        
        // Deshabilitar botón
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Ingresando...');
        errorDiv.addClass('d-none');

        $.ajax({
            url: '<?= getBaseUrl() ?>?action=login_ajax',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Login exitoso - redirigir al dashboard
                    window.location.href = '<?= getBaseUrl() ?>?action=dashboard';
                } else {
                    // Mostrar error
                    errorDiv.removeClass('d-none').html('<i class="fas fa-exclamation-circle me-2"></i>' + response.message);
                    btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt me-2"></i>Ingresar');
                }
            },
            error: function() {
                errorDiv.removeClass('d-none').html('<i class="fas fa-exclamation-circle me-2"></i>Error de conexión con el servidor');
                btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt me-2"></i>Ingresar');
            }
        });
    });

    // === VALIDACIÓN DE FORMULARIOS BOOTSTRAP ===
    (function() {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            if (form.id !== 'formLogin') { // No interferir con login AJAX
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            }
        });
    })();

    // === AUTO-CERRAR ALERTAS ===
    setTimeout(function() {
        $('.alert-dismissible').fadeOut('slow');
    }, 5000);

    // === TOOLTIPS ===
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(el) {
        return new bootstrap.Tooltip(el);
    });

    // === CONFIRMACIÓN PARA ACCIONES PELIGROSAS ===
    $(document).on('click', '.btn-danger, .btn-delete', function(e) {
        if (!confirm('¿Estás seguro de realizar esta acción?')) {
            e.preventDefault();
        }
    });

});
