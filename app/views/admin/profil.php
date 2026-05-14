<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-person-circle me-2"></i>Mon Profil</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=admin&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Mon Profil</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <!-- Informations du profil -->
        <div class="col-lg-8">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Informations Personnelles</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom Complet</label>
                                    <input type="text" name="nom" class="form-control" 
                                           value="<?= htmlspecialchars($admin['nom'] ?? '') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?= htmlspecialchars($admin['email'] ?? '') ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="mb-3"><i class="bi bi-shield-lock me-2"></i>Changer le Mot de Passe</h6>
                        <p class="text-muted small mb-3">Laissez vide si vous ne souhaitez pas changer votre mot de passe</p>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nouveau Mot de Passe</label>
                                    <input type="password" name="mot_de_passe" class="form-control" id="motDePasse">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirmer le Mot de Passe</label>
                                    <input type="password" name="confirm_password" class="form-control" id="confirmPassword">
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Mettre à Jour le Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Aperçu du profil -->
        <div class="col-lg-4">
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-eye me-2"></i>Aperçu du Profil</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-person fs-1"></i>
                        </div>
                    </div>
                    <h5 class="mb-1"><?= htmlspecialchars($admin['nom'] ?? '') ?></h5>
                    <p class="text-muted mb-3"><?= htmlspecialchars($admin['email'] ?? '') ?></p>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-person-badge me-2"></i>Rôle</span>
                            <span class="badge bg-primary">Administrateur</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-calendar me-2"></i>Membre depuis</span>
                            <span><?= date('d/m/Y', strtotime($admin['created_at'] ?? 'now')) ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-shield-check me-2"></i>Statut</span>
                            <span class="badge bg-success">Actif</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Informations de sécurité -->
            <div class="card mt-4 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Sécurité</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-key text-warning me-2"></i>
                        <div>
                            <small class="text-muted d-block">Dernière connexion</small>
                            <span>Aujourd'hui à 14:30</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-lock text-info me-2"></i>
                        <div>
                            <small class="text-muted d-block">Sécurité du compte</small>
                            <span class="text-success">Sécurisé</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validation des mots de passe
    const motDePasse = document.getElementById('motDePasse');
    const confirmPassword = document.getElementById('confirmPassword');
    
    function validatePasswords() {
        if (motDePasse.value && confirmPassword.value) {
            if (motDePasse.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                confirmPassword.setCustomValidity('');
            }
        } else {
            confirmPassword.setCustomValidity('');
        }
    }
    
    motDePasse.addEventListener('input', validatePasswords);
    confirmPassword.addEventListener('input', validatePasswords);
    
    // Animation du bouton de soumission
    const submitBtn = document.querySelector('button[type="submit"]');
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function() {
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Mise à jour...';
        submitBtn.disabled = true;
    });
    
    // Auto-resize textarea si nécessaire
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"]');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
});
</script>

<style>
.focused .form-label {
    color: #0d6efd;
    font-weight: 500;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transition: box-shadow 0.3s ease-in-out;
}

.btn-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.4);
}

.badge {
    font-size: 0.75em;
}

.list-group-item {
    border: none;
    padding: 0.5rem 0;
}

.list-group-item:not(:last-child) {
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}
</style>

<?php include 'app/views/layouts/footer.php'; ?>