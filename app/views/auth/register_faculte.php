<?php include 'app/views/layouts/header.php'; ?>

<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg animate__animated animate__fadeInUp">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-building text-primary fs-1"></i>
                        </div>
                        <h3 class="fw-bold">Inscription Faculté</h3>
                        <p class="text-muted">Créez votre compte faculté UPay</p>
                    </div>
                    
                    <?php if (isset($error)): ?>
                    <div class="alert alert-danger animate__animated animate__shakeX">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($success)): ?>
                    <div class="alert alert-success animate__animated animate__bounceIn">
                        <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=auth&action=registerFaculte">
                        <input type="hidden" name="csrf_token" value="<? $_SESSION['csrf_token'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Nom de la Faculté <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control" required
                                   placeholder="Ex: Faculté des Sciences Informatiques"
                                   value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Sigle <span class="text-danger">*</span></label>
                            <input type="text" name="sigle" class="form-control" required
                                   placeholder="Ex: FSI" maxlength="10"
                                   value="<?= htmlspecialchars($_POST['sigle'] ?? '') ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" required
                                       placeholder="faculte@ulpgl.ac.cd"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" required
                                       minlength="8" placeholder="Minimum 8 caractères">
                                <button type="button" class="btn btn-outline-secondary toggle-password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirm" class="form-control" required
                                       minlength="8" placeholder="Confirmez le mot de passe">
                                <button type="button" class="btn btn-outline-secondary toggle-password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mb-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <small>Votre compte devra être validé par l'administrateur avant de pouvoir accéder au système.</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                            <i class="bi bi-person-plus me-2"></i>Créer le Compte
                        </button>
                        
                        <div class="text-center">
                            <span class="text-muted">Déjà inscrit?</span>
                            <a href="<?= APP_URL ?>/index.php?controller=auth&action=login" class="text-decoration-none">
                                Se connecter
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="<?= APP_URL ?>" class="text-muted text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.previousElementSibling;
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
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
