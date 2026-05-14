<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - UPay ULPGL</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
    <link rel="shortcut icon" href="<?= APP_URL ?>/assets/logo/Ulpgl logo.jpg" type="image/x-icon">

    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 20px;
        }
        
        .auth-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            max-width: 450px;
            width: 100%;
            overflow: hidden;
        }
        
        .auth-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .auth-header .logo {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 32px;
        }
        
        .auth-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        
        .auth-header p {
            margin: 5px 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        
        .auth-body {
            padding: 30px;
        }
        
        .auth-footer {
            padding: 20px 30px 30px;
            text-align: center;
            background: #f8f9fa;
        }
        
        .auth-footer p {
            margin: 0 0 10px;
            color: #6c757d;
        }
        
        .form-label {
            font-weight: 500;
            color: #333;
        }
        
        .input-group-text {
            background: #f8f9fa;
            border-color: #ced4da;
        }
        
        .password-strength {
            height: 5px;
            border-radius: 3px;
            margin-top: 5px;
            transition: all 0.3s ease;
        }
        
        .password-strength.weak {
            background: #dc3545;
            width: 33%;
        }
        
        .password-strength.medium {
            background: #ffc107;
            width: 66%;
        }
        
        .password-strength.strong {
            background: #198754;
            width: 100%;
        }
    </style>
</head>
<body class="<?= $bodyClass ?>">
    <div class="container">
        <div class="auth-card animate__animated animate__fadeIn">
            <div class="auth-header">
                <div class="logo">
                    <i class="bi bi-wallet2"></i>
                </div>
                <h1>UPay</h1>
                <p>Système de Gestion des Paiements - ULPGL Goma</p>
            </div>
            
            <div class="auth-body">
                <h4 class="text-center mb-4">
                    <i class="bi bi-shield-lock me-2"></i>Nouveau mot de passe
                </h4>
                
                <?php if (isset($error) && $error): ?>
                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($success) && $success): ?>
                <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                
                <div class="text-center mt-4">
                    <a href="<?= APP_URL ?>/index.php?controller=auth&action=login" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
                    </a>
                </div>
                <?php elseif (isset($token) && $token): ?>
                <p class="text-muted text-center mb-4">
                    Veuillez entrer votre nouveau mot de passe ci-dessous.
                </p>
                
                <form method="POST" action="<?= APP_URL ?>/index.php?controller=auth&action=resetPassword&token=<?= htmlspecialchars($token) ?>" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="password" class="form-label">Nouveau mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Entrez votre nouveau mot de passe" required minlength="6">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Le mot de passe doit contenir au moins 6 caractères.</div>
                        <div class="password-strength" id="passwordStrength"></div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Confirmez votre mot de passe" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Veuillez confirmer votre mot de passe.</div>
                        <div id="passwordMatch" class="small mt-1"></div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-check2-circle me-2"></i> Réinitialiser le mot de passe
                    </button>
                </form>
                <?php else: ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Lien de réinitialisation invalide.
                </div>
                <div class="text-center mt-3">
                    <a href="<?= APP_URL ?>/index.php?controller=auth&action=forgotPassword" class="btn btn-outline-primary">
                        Demander un nouveau lien
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if (!isset($success) || !$success): ?>
            <div class="auth-footer">
                <p class="mb-2">Vous vous souvenez de votre mot de passe ?</p>
                <a href="<?= APP_URL ?>/index.php?controller=auth&action=login" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
                </a>
                <hr>
                <a href="<?= APP_URL ?>" class="text-muted small">
                    <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
        
        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const password = document.getElementById('confirm_password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const strengthBar = document.getElementById('passwordStrength');
        const matchDiv = document.getElementById('passwordMatch');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            // Reset
            strengthBar.className = 'password-strength';
            
            if (password.length === 0) {
                strengthBar.style.width = '0';
            } else if (password.length < 6) {
                strengthBar.classList.add('weak');
            } else if (password.length < 10) {
                strengthBar.classList.add('medium');
            } else {
                strengthBar.classList.add('strong');
            }
        });
        
        confirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirm = this.value;
            
            if (confirm.length === 0) {
                matchDiv.innerHTML = '';
                matchDiv.className = 'small mt-1';
            } else if (password === confirm) {
                matchDiv.innerHTML = '<i class="bi bi-check-circle text-success"></i> Les mots de passe correspondent';
                matchDiv.className = 'small mt-1 text-success';
            } else {
                matchDiv.innerHTML = '<i class="bi bi-x-circle text-danger"></i> Les mots de passe ne correspondent pas';
                matchDiv.className = 'small mt-1 text-danger';
            }
        });
        
        // Form validation
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            
            Array.from(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    const password = document.getElementById('password').value;
                    const confirm = document.getElementById('confirm_password').value;
                    
                    if (password !== confirm) {
                        event.preventDefault();
                        event.stopPropagation();
                        document.getElementById('passwordMatch').innerHTML = '<i class="bi bi-x-circle text-danger"></i> Les mots de passe ne correspondent pas';
                        document.getElementById('passwordMatch').className = 'small mt-1 text-danger';
                    }
                    
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
