<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Welcome Banner -->
    <div class="welcome-banner mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2><i class="bi bi-building me-2"></i><?= htmlspecialchars($faculte['nom']) ?></h2>
                <p class="mb-0 opacity-90">
                    <span class="badge bg-light text-primary"><?= htmlspecialchars($faculte['sigle']) ?></span>
                    <span class="ms-2"><?= htmlspecialchars($faculte['email']) ?></span>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements" class="btn btn-light">
                    <i class="bi bi-list-check me-2"></i>Voir les Paiements
                </a>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4 stagger-animation">
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card primary h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-people"></i></div>
                    <div class="stats-value"><?= number_format($stats['etudiants']) ?></div>
                    <div class="stats-label">Étudiants Inscrits</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card warning h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-clock"></i></div>
                    <div class="stats-value text-warning"><?= $paiementsEnAttente ?></div>
                    <div class="stats-label">Paiements en Attente</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card success h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stats-value text-success"><?= number_format($stats['paiements']['valides'] ?? 0) ?></div>
                    <div class="stats-label">Paiements Validés</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card info h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-currency-dollar"></i></div>
                    <div class="stats-value text-info"><?= number_format($stats['paiements']['montant_total'] ?? 0, 0) ?></div>
                    <div class="stats-label">Total Collecté (USD)</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Paiements récents -->
        <div class="col-lg-8">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Paiements Récents</h5>
                    <a href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Type</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($paiementsRecents)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Aucun paiement récent
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($paiementsRecents as $p): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($p['etudiant_nom']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($p['matricule']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($p['type_frais_nom']) ?></td>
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
                                    <td class="text-center">
                                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=voirPaiement&id=<?= $p['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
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
        
        <!-- Actions rapides -->
        <div class="col-lg-4">
            <div class="card h-100 animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i>Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements&statut=en_attente" class="btn btn-warning text-dark">
                            <i class="bi bi-clock me-2"></i>Paiements à Valider
                            <?php if ($paiementsEnAttente > 0): ?>
                            <span class="badge bg-dark ms-2"><?= $paiementsEnAttente ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=filieres" class="btn btn-outline-primary">
                            <i class="bi bi-diagram-3 me-2"></i>Gérer les Filières
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=promotions" class="btn btn-outline-primary">
                            <i class="bi bi-layers me-2"></i>Gérer les Promotions
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=frais" class="btn btn-outline-primary">
                            <i class="bi bi-currency-dollar me-2"></i>Configurer les Frais
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=etudiants" class="btn btn-outline-primary">
                            <i class="bi bi-people me-2"></i>Liste des Étudiants
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=rechercherEtudiant" class="btn btn-outline-info">
                            <i class="bi bi-search me-2"></i>Rechercher un Étudiant
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=rapports" class="btn btn-outline-success">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i>Générer des Rapports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistiques -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Statistiques des Paiements</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center border-end">
                            <div class="py-3">
                                <div class="display-6 text-warning"><?= number_format($stats['paiements']['en_attente'] ?? 0) ?></div>
                                <p class="text-muted mb-0">En Attente</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center border-end">
                            <div class="py-3">
                                <div class="display-6 text-success"><?= number_format($stats['paiements']['valides'] ?? 0) ?></div>
                                <p class="text-muted mb-0">Validés</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="py-3">
                                <div class="display-6 text-danger"><?= number_format($stats['paiements']['rejetes'] ?? 0) ?></div>
                                <p class="text-muted mb-0">Rejetés</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/layouts/footer.php'; ?>
