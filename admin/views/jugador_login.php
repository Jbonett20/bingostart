<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Jugador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetAdmin('assets/css/style.css') ?>">
</head>
<body class="login-page">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card login-card shadow-lg border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="login-icon mb-3">
                                <i class="fas fa-user-friends fa-3x text-success"></i>
                            </div>
                            <h1 class="h3 fw-bold">BingoStart</h1>
                            <p class="text-muted small">Acceso Jugadores</p>
                        </div>

                        <form id="formLoginJugador" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="usuario" class="form-label fw-semibold">
                                    <i class="fas fa-user me-2"></i>Usuario
                                </label>
                                <input type="text" class="form-control form-control-lg" 
                                       id="usuario" name="usuario" 
                                       placeholder="Tu usuario" required autofocus>
                                <div class="invalid-feedback">Ingresa tu usuario</div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2"></i>Contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" 
                                           id="password" name="password" 
                                           placeholder="Tu contraseña" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">Ingresa tu contraseña</div>
                            </div>
                            <button type="submit" class="btn btn-success btn-lg w-100 mb-3 fw-bold" id="btnLoginJugador">
                                <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                            </button>
                            <div id="loginError" class="alert alert-danger d-none mt-3"></div>
                            <div id="loginSuccess" class="alert alert-success d-none mt-3">
                                <i class="fas fa-check-circle me-2"></i>Ingresando...
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="http://localhost/bingostart/dashboard/?action=login" class="text-decoration-none small">
                                <i class="fas fa-shield-alt me-1"></i>Panel Administrativo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#formLoginJugador').on('submit', function(e) {
            e.preventDefault();
            if (!this.checkValidity()) { $(this).addClass('was-validated'); return; }

            const btn = $('#btnLoginJugador');
            const errorDiv = $('#loginError');
            const successDiv = $('#loginSuccess');
            
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Ingresando...');
            errorDiv.addClass('d-none');
            successDiv.addClass('d-none');

            const base = window.location.href.split('?')[0];
            $.ajax({
                url: base + '?action=login_post',
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        successDiv.removeClass('d-none');
                        setTimeout(function() {
                            window.location.href = base + '?action=bingos';
                        }, 500);
                    } else {
                        errorDiv.removeClass('d-none').html('<i class="fas fa-exclamation-circle me-2"></i>' + response.message);
                        btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt me-2"></i>Ingresar');
                    }
                },
                error: function() {
                    errorDiv.removeClass('d-none').html('<i class="fas fa-exclamation-circle me-2"></i>Error de conexión');
                    btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt me-2"></i>Ingresar');
                }
            });
        });
    });
    </script>
</body>
</html>
