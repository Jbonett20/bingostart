<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingoStart - Login Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="login-page">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card login-card shadow-lg border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="login-icon mb-3">
                                <i class="fas fa-dice-d6 fa-3x text-primary"></i>
                            </div>
                            <h1 class="h3 fw-bold">BingoStart</h1>
                            <p class="text-muted small">Panel Administrativo</p>
                        </div>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form id="formLogin" action="<?= getBaseUrl() ?>/index.php?action=login_ajax" method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="usuario" class="form-label fw-semibold">
                                    <i class="fas fa-user me-2"></i>Usuario
                                </label>
                                <input type="text" class="form-control form-control-lg" 
                                       id="usuario" name="usuario" 
                                       placeholder="Ingresa tu usuario"
                                       required autofocus>
                                <div class="invalid-feedback">Por favor ingresa tu usuario</div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2"></i>Contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" 
                                           id="password" name="password" 
                                           placeholder="Ingresa tu contraseña" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">Por favor ingresa tu contraseña</div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3 fw-bold" id="btnLogin">
                                <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                            </button>
                            <div id="loginError" class="alert alert-danger d-none mt-3"></div>
                            <div id="loginSuccess" class="alert alert-success d-none mt-3">
                                <i class="fas fa-check-circle me-2"></i>Login exitoso, redirigiendo...
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="http://localhost/bingostart/admin/?action=login" class="text-decoration-none small text-success">
                                <i class="fas fa-user-friends me-1"></i>Acceso Jugadores
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= asset('js/main.js') ?>"></script>
    <script>
    // Login AJAX - directo aquí para evitar problemas de rutas
    $(document).ready(function() {
        $('#formLogin').on('submit', function(e) {
            e.preventDefault();
            
            if (!this.checkValidity()) {
                $(this).addClass('was-validated');
                return;
            }

            const btn = $('#btnLogin');
            const errorDiv = $('#loginError');
            const successDiv = $('#loginSuccess');
            
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Ingresando...');
            errorDiv.addClass('d-none');
            successDiv.addClass('d-none');

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        successDiv.removeClass('d-none');
                        errorDiv.addClass('d-none');
                        setTimeout(function() {
                            window.location.href = '<?= getBaseUrl() ?>?action=dashboard';
                        }, 500);
                    } else {
                        errorDiv.removeClass('d-none').html('<i class="fas fa-exclamation-circle me-2"></i>' + response.message);
                        btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt me-2"></i>Ingresar');
                    }
                },
                error: function(xhr, status, error) {
                    errorDiv.removeClass('d-none').html('<i class="fas fa-exclamation-circle me-2"></i>Error de conexión: ' + error);
                    btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt me-2"></i>Ingresar');
                }
            });
        });
    });
    </script>
</body>
</html>
