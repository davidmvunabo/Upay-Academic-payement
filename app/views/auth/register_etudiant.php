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
    
    <style>
        .auth-card {
            max-width: 600px;
        }
    </style>
</head>
<body class="<?= $bodyClass ?>">
    <div class="container py-4">
        <div class="auth-card mx-auto animate__animated animate__fadeIn">
            <div class="auth-header">
                <div class="logo">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <h1>Inscription Étudiant</h1>
                <p>Créez votre compte pour accéder à UPay</p>
            </div>
            
            <div class="auth-body">
                <?php if (isset($error) && $error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="<?= APP_URL ?>/index.php?controller=auth&action=registerEtudiant" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="matricule" class="form-label">Numéro Matricule <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                <input type="text" class="form-control" id="matricule" name="matricule" 
                                       value="<?= htmlspecialchars($_POST['matricule'] ?? '') ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nom_complet" class="form-label">Nom Complet <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="nom_complet" name="nom_complet" 
                                   value="<?= htmlspecialchars($_POST['nom_complet'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="faculte_id" class="form-label">Faculté <span class="text-danger">*</span></label>
                            <select class="form-select" id="faculte_id" name="faculte_id" required>
                                <option value="">Sélectionner une faculté...</option>
                                <?php foreach ($facultes as $faculte): ?>
                                <option value="<?= $faculte['id'] ?>" <?= (isset($_POST['faculte_id']) && $_POST['faculte_id'] == $faculte['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($faculte['nom']) ?> (<?= htmlspecialchars($faculte['sigle']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="filiere_id" class="form-label">Filière <span class="text-danger">*</span></label>
                            <select class="form-select" id="filiere_id" name="filiere_id" required disabled>
                                <option value="">Sélectionner d'abord une faculté...</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="promotion_id" class="form-label">Promotion <span class="text-danger">*</span></label>
                            <select class="form-select" id="promotion_id" name="promotion_id" required disabled>
                                <option value="">Sélectionner d'abord une filière...</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="annee_academique_id" class="form-label">Année Académique <span class="text-danger">*</span></label>
                            <select class="form-select" id="annee_academique_id" name="annee_academique_id" required>
                                <option value="">Sélectionner...</option>
                                <?php foreach ($annees as $annee): ?>
                                <option value="<?= $annee['id'] ?>" <?= $annee['est_active'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($annee['annee']) ?> <?= $annee['est_active'] ? '(Active)' : '' ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                <input type="tel" class="form-control" id="telephone" name="telephone" 
                                       value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" placeholder="+243...">
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control" id="adresse" name="adresse" 
                                       value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mot_de_passe" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" 
                                       minlength="6" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimum 6 caractères</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                J'accepte les <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">conditions d'utilisation</a>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-person-plus me-2"></i> Créer mon compte
                    </button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p class="mb-0">Déjà inscrit ? <a href="<?= APP_URL ?>/index.php?controller=auth&action=login">Se connecter</a></p>
            </div>
        </div>
    </div>
    
    <!-- Modal Conditions -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Conditions d'utilisation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Acceptation des conditions</h6>
                    <p>En créant un compte sur UPay, vous acceptez les présentes conditions d'utilisation.</p>
                    
                    <h6>2. Utilisation du service</h6>
                    <p>Le service UPay est destiné exclusivement aux étudiants de l'ULPGL Goma pour la gestion de leurs paiements académiques.</p>
                    
                    <h6>3. Responsabilités</h6>
                    <p>Vous êtes responsable de la véracité des informations fournies et de la sécurité de votre compte.</p>
                    
                    <h6>4. Protection des données</h6>
                    <p>Vos données personnelles sont protégées conformément à la réglementation en vigueur.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">J'ai compris</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const APP_URL = '<?= APP_URL ?>';
        
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });
        });
        
        // Load filieres when faculte changes
        document.getElementById('faculte_id').addEventListener('change', function() {
            const faculteId = this.value;
            const filiereSelect = document.getElementById('filiere_id');
            const promotionSelect = document.getElementById('promotion_id');
            
            // Reset
            filiereSelect.innerHTML = '<option value="">Chargement...</option>';
            filiereSelect.disabled = true;
            promotionSelect.innerHTML = '<option value="">Sélectionner d\'abord une filière...</option>';
            promotionSelect.disabled = true;
            
            if (!faculteId) {
                filiereSelect.innerHTML = '<option value="">Sélectionner d\'abord une faculté...</option>';
                return;
            }
            
            fetch(APP_URL + '/index.php?controller=api&action=filieres&faculte_id=' + faculteId)
                .then(response => response.json())
                .then(data => {
                    filiereSelect.innerHTML = '<option value="">Sélectionner une filière...</option>';
                    data.forEach(function(filiere) {
                        filiereSelect.innerHTML += `<option value="${filiere.id}">${filiere.nom} (${filiere.code})</option>`;
                    });
                    filiereSelect.disabled = false;
                })
                .catch(error => {
                    filiereSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        });
        
        // Load promotions when filiere changes
        document.getElementById('filiere_id').addEventListener('change', function() {
            const filiereId = this.value;
            const promotionSelect = document.getElementById('promotion_id');
            
            promotionSelect.innerHTML = '<option value="">Chargement...</option>';
            promotionSelect.disabled = true;
            
            if (!filiereId) {
                promotionSelect.innerHTML = '<option value="">Sélectionner d\'abord une filière...</option>';
                return;
            }
            
            fetch(APP_URL + '/index.php?controller=api&action=promotions&filiere_id=' + filiereId)
                .then(response => response.json())
                .then(data => {
                    promotionSelect.innerHTML = '<option value="">Sélectionner une promotion...</option>';
                    data.forEach(function(promotion) {
                        promotionSelect.innerHTML += `<option value="${promotion.id}">${promotion.nom}</option>`;
                    });
                    promotionSelect.disabled = false;
                })
                .catch(error => {
                    promotionSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        });
        
        // Form validation
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            
            Array.from(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    // Check password match
                    const password = document.getElementById('mot_de_passe');
                    const confirm = document.getElementById('confirm_password');
                    
                    if (password.value !== confirm.value) {
                        confirm.setCustomValidity('Les mots de passe ne correspondent pas');
                    } else {
                        confirm.setCustomValidity('');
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
