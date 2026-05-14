<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-person-circle me-2"></i>Mon Profil</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Profil</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Informations personnelles -->
        <div class="col-lg-8">
            <div class="card animate__animated animate__fadeInLeft">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Informations Personnelles</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=updateProfil">
                        <!-- <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>"> -->
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom Complet <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control" 
                                       value="<?= htmlspecialchars($comptable['nom']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sigle <span class="text-danger">*</span></label>
                                <input type="text" name="sigle" class="form-control" 
                                       value="<?= htmlspecialchars($comptable['sigle']) ?>" readonly>
                                <div class="form-text">Le sigle ne peut pas être modifié</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= htmlspecialchars($comptable['email']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" name="telephone" class="form-control" 
                                       value="<?= htmlspecialchars($comptable['telephone'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"
                                          placeholder="Description de la comptabilité..."><?= htmlspecialchars($comptable['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between">
                            <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Informations du compte -->
        <div class="col-lg-4">
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Sécurité du Compte</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Statut du Compte</label>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-<?= $comptable['est_valide'] ? 'success' : 'warning' ?>">
                                <?= $comptable['est_valide'] ? 'Validé' : 'En attente de validation' ?>
                            </span>
                            <?php if (!$comptable['est_valide']): ?>
                                <small class="text-muted ms-2">Contactez l'administrateur</small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Compte Actif</label>
                        <span class="badge bg-<?= $comptable['est_actif'] ? 'success' : 'danger' ?>">
                            <?= $comptable['est_actif'] ? 'Actif' : 'Désactivé' ?>
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Dernière Connexion</label>
                        <p class="text-muted mb-0">
                            <?= $comptable['updated_at'] ? date('d/m/Y H:i', strtotime($comptable['updated_at'])) : 'Jamais' ?>
                        </p>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Changer le Mot de Passe</h6>
                    
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=updatePassword">
                        
                        <div class="mb-3">
                            <label class="form-label">Mot de Passe Actuel</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nouveau Mot de Passe</label>
                            <input type="password" name="new_password" class="form-control" 
                                   minlength="8" required>
                            <div class="form-text">Minimum 8 caractères</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Confirmer le Nouveau Mot de Passe</label>
                            <input type="password" name="confirm_password" class="form-control" 
                                   minlength="8" required>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-key me-1"></i>Changer le Mot de Passe
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Statistiques -->
            <div class="card mt-4 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="p-3 bg-primary bg-opacity-10 rounded mb-3">
                                <i class="bi bi-credit-card fs-2 text-primary"></i>
                                <h6 class="mt-2 mb-0"><?= isset($stats['total']) ? $stats['total'] : '0' ?></h6>
                                <small class="text-muted">Paiements Total</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-success bg-opacity-10 rounded mb-3">
                                <i class="bi bi-check-circle fs-2 text-success"></i>
                                <h6 class="mt-2 mb-0"><?= isset($stats['valides']) ? $stats['valides'] : '0' ?></h6>
                                <small class="text-muted">Validés</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-warning bg-opacity-10 rounded mb-3">
                                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
                                <h6 class="mt-2 mb-0"><?= isset($stats['en_attente']) ? $stats['en_attente'] : '0' ?></h6>
                                <small class="text-muted">En Attente</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-danger bg-opacity-10 rounded mb-3">
                                <i class="bi bi-x-circle fs-2 text-danger"></i>
                                <h6 class="mt-2 mb-0"><?= isset($stats['rejetes']) ? $stats['rejetes'] : '0' ?></h6>
                                <small class="text-muted">Rejetés</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-info bg-opacity-10 rounded">
                                <i class="bi bi-currency-dollar fs-2 text-info"></i>
                                <h6 class="mt-2 mb-0"><?= isset($stats['montant_total']) ? number_format($stats['montant_total'], 2) : '0.00' ?> $</h6>
                                <small class="text-muted">Montant Total Validé</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card-header {
    background: linear-gradient(135deg, #198754 0%, #146c43 100%);
    color: white;
    border-radius: 0.5rem 0.5rem 0 0;
}

.form-control:focus {
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #198754 0%, #146c43 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #146c43 0%, #198754 100%);
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    border: none;
    color: #212529;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #fd7e14 0%, #ffc107 100%);
    color: #212529;
}

.badge {
    font-size: 0.875rem;
}
</style>

<?php include 'app/views/layouts/footer.php'; ?>