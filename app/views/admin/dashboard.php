<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Welcome Banner -->
    <div class="welcome-banner mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2><i class="bi bi-shield-check me-2"></i>Administration UPay</h2>
                <p class="mb-0 opacity-90">Tableau de bord administrateur - ULPGL Goma</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="badge bg-light text-primary fs-6">
                    <i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y') ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4 stagger-animation">
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card primary h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-mortarboard"></i></div>
                    <div class="stats-value"><?= number_format($statsEtudiants['total'] ?? 0) ?></div>
                    <div class="stats-label">Étudiants Inscrits</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card success h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-building"></i></div>
                    <div class="stats-value text-success"><?= count($facultes) ?></div>
                    <div class="stats-label">Facultés Actives</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card warning h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-person-check"></i></div>
                    <div class="stats-value text-warning"><?= $facultesPending + $comptabilitesPending ?></div>
                    <div class="stats-label">Comptes en Attente</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card info h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-credit-card"></i></div>
                    <div class="stats-value text-info"><?= number_format($statsPaiements['valide'] ?? 0) ?></div>
                    <div class="stats-label">Paiements Validés</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Comptes en attente -->
        <?php if ($facultesPending + $comptabilitesPending > 0): ?>
        <div class="col-12">
            <div class="alert alert-warning d-flex align-items-center animate__animated animate__pulse" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    <strong><?= $facultesPending + $comptabilitesPending ?> compte(s) en attente de validation!</strong>
                    <a href="<?= APP_URL ?>/index.php?controller=admin&action=comptes" class="alert-link ms-2">
                        Voir les demandes <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Étudiants récents -->
        <div class="col-lg-6">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Inscriptions Récentes</h5>
                    <a href="<?= APP_URL ?>/index.php?controller=admin&action=etudiants" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Faculté</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($etudiantsRecents)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        Aucune inscription récente
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($etudiantsRecents as $e): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($e['nom_complet']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($e['matricule']) ?></small>
                                    </td>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($e['faculte_sigle']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($e['created_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Paiements récents -->
        <div class="col-lg-6">
            <div class="card h-100 animate__animated animate__fadeInRight">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Paiements Récents</h5>
                    <a href="<?= APP_URL ?>/index.php?controller=admin&action=statistiques" class="btn btn-sm btn-outline-primary">
                        Statistiques
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-center">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($paiementsRecents)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        Aucun paiement récent
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($paiementsRecents as $p): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($p['etudiant_nom']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($p['type_frais_nom']) ?></small>
                                    </td>
                                    <td class="text-end"><?= number_format($p['montant'], 2) ?> $</td>
                                    <td class="text-center">
                                        <?php if ($p['statut'] === 'valide'): ?>
                                        <span class="badge bg-success">Validé</span>
                                        <?php elseif ($p['statut'] === 'rejete'): ?>
                                        <span class="badge bg-danger">Rejeté</span>
                                        <?php else: ?>
                                        <span class="badge bg-warning text-dark">En attente</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions rapides -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i>Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2 col-6">
                            <a href="<?= APP_URL ?>/index.php?controller=admin&action=etudiants" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-mortarboard fs-4 d-block mb-2"></i>
                                Étudiants
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="<?= APP_URL ?>/index.php?controller=admin&action=comptes" class="btn btn-outline-warning w-100 py-3">
                                <i class="bi bi-person-check fs-4 d-block mb-2"></i>
                                Comptes
                                <?php if ($facultesPending + $comptabilitesPending > 0): ?>
                                <span class="badge bg-danger"><?= $facultesPending + $comptabilitesPending ?></span>
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="<?= APP_URL ?>/index.php?controller=admin&action=annees" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-calendar3 fs-4 d-block mb-2"></i>
                                Années
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="<?= APP_URL ?>/index.php?controller=admin&action=statistiques" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-graph-up fs-4 d-block mb-2"></i>
                                Statistiques
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="<?= APP_URL ?>/index.php?controller=admin&action=profil" class="btn btn-outline-secondary w-100 py-3">
                                <i class="bi bi-gear fs-4 d-block mb-2"></i>
                                Paramètres
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Facultés -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-building me-2"></i>Facultés Actives</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($facultes as $f): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="card border h-100">
                                <div class="card-body text-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="bi bi-building text-primary fs-4"></i>
                                    </div>
                                    <h6 class="mb-1"><?= htmlspecialchars($f['sigle']) ?></h6>
                                    <p class="text-muted small mb-0"><?= htmlspecialchars($f['nom']) ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/layouts/footer.php'; ?>
