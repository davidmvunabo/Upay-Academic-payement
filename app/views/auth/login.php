<?php
// // Utilisez le mot de passe exact de l'admin
// $hashde = password_hash('admin123', PASSWORD_DEFAULT); 
// echo $hashde;
?>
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
                <h4 class="text-center mb-4">Connexion</h4>
                
                <?php if (isset($error) && $error): ?>
                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="<?= APP_URL ?>/index.php?controller=auth&action=login" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type de compte</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Sélectionner...</option>
                            <option value="etudiant">Étudiant</option>
                            <option value="faculte">Faculté</option>
                            <option value="comptabilite">Comptabilité</option>
                            <option value="admin">Administrateur</option>
                        </select>
                        <div class="invalid-feedback">Veuillez sélectionner un type de compte.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="identifiant" class="form-label">
                            <span id="identifiantLabel">Identifiant</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="identifiant" name="identifiant" 
                                   placeholder="Entrez votre identifiant" required>
                        </div>
                        <div class="invalid-feedback">Veuillez entrer votre identifiant.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Entrez votre mot de passe" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Veuillez entrer votre mot de passe.</div>
                    </div>
                    
                    <div class="mb-4 text-end">
                        <a href="<?= APP_URL ?>/index.php?controller=auth&action=forgotPassword" class="text-muted small text-decoration-none">
                            <i class="bi bi-question-circle me-1"></i> Mot de passe oublié ?
                        </a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
                    </button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p class="mb-2">Pas encore de compte ?</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="<?= APP_URL ?>/index.php?controller=auth&action=registerEtudiant" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-mortarboard me-1"></i> Inscription Étudiant
                    </a>
                    <a href="<?= APP_URL ?>/index.php?controller=auth&action=registerFaculte" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-building me-1"></i> Inscription Faculté
                    </a>
                    <a href="<?= APP_URL ?>/index.php?controller=auth&action=registerComptabilite" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-calculator me-1"></i> Inscription Comptabilité
                    </a>
                </div>
                <hr>
                <a href="<?= APP_URL ?>" class="text-muted small">
                    <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
                </a>
            </div>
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
        
        // Update identifiant label based on type
        document.getElementById('type').addEventListener('change', function() {
            const label = document.getElementById('identifiantLabel');
            const input = document.getElementById('identifiant');
            
            switch(this.value) {
                case 'etudiant':
                    label.textContent = 'Numéro Matricule';
                    input.placeholder = 'Entrez votre numéro matricule';
                    break;
                case 'faculte':
                case 'comptabilite':
                    label.textContent = 'Adresse Email';
                    input.placeholder = 'Entrez votre adresse email';
                    break;
                case 'admin':
                    label.textContent = 'Nom d\'utilisateur';
                    input.placeholder = 'Entrez votre nom d\'utilisateur';
                    break;
                default:
                    label.textContent = 'Identifiant';
                    input.placeholder = 'Entrez votre identifiant';
            }
        });
        
        // Form validation
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            
            Array.from(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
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
