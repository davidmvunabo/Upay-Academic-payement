<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <div class="row">
        <!-- Main Content -->
        <div class="col-12">
            <!-- Welcome Banner -->
            <div class="welcome-banner mb-4 animate__animated animate__fadeIn">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2><i class="bi bi-hand-wave me-2"></i>Bienvenue, <?= htmlspecialchars($etudiant['nom_complet']) ?>!</h2>
                        <p class="mb-0 opacity-90">
                            <i class="bi bi-mortarboard me-1"></i> <?= htmlspecialchars($etudiant['faculte_sigle']) ?> - 
                            <?= htmlspecialchars($etudiant['filiere_nom']) ?> - 
                            <?= htmlspecialchars($etudiant['promotion_nom']) ?>
                            <span class="badge bg-light text-primary ms-2"><?= htmlspecialchars($etudiant['annee_academique']) ?></span>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=nouveauPaiement" class="btn btn-light">
                            <i class="bi bi-plus-circle me-2"></i>Nouveau Paiement
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row g-4 mb-4 stagger-animation">
                <div class="col-md-6 col-lg-3">
                    <div class="card stats-card primary h-100">
                        <div class="card-body">
                            <div class="stats-icon"><i class="bi bi-currency-dollar"></i></div>
                            <div class="stats-value"><?= number_format($stats['total_frais'], 0) ?></div>
                            <div class="stats-label">Total Frais (USD)</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card stats-card success h-100">
                        <div class="card-body">
                            <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                            <div class="stats-value text-success"><?= number_format($stats['total_paye'], 0) ?></div>
                            <div class="stats-label">Total Payé (USD)</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card stats-card warning h-100">
                        <div class="card-body">
                            <div class="stats-icon"><i class="bi bi-exclamation-circle"></i></div>
                            <div class="stats-value text-warning"><?= number_format($stats['reste_a_payer'], 0) ?></div>
                            <div class="stats-label">Reste à Payer (USD)</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card stats-card info h-100">
                        <div class="card-body">
                            <div class="stats-icon"><i class="bi bi-percent"></i></div>
                            <div class="stats-value text-info"><?= $stats['pourcentage'] ?>%</div>
                            <div class="stats-label">Progression</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: <?= $stats['pourcentage'] ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Frais à payer -->
                <div class="col-lg-6">
                    <div class="card h-100 animate__animated animate__fadeInLeft">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Frais à Payer</h5>
                            <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=frais" class="btn btn-sm btn-outline-primary">
                                Voir tout
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Type de Frais</th>
                                            <th class="text-end">Montant</th>
                                            <th class="text-end">Payé</th>
                                            <th class="text-center">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($frais)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Aucun frais configuré pour votre promotion
                                            </td>
                                        </tr>
                                        <?php else: ?>
                                        <?php foreach ($frais as $f): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($f['type_frais_nom']) ?></strong>
                                                <br><small class="text-muted"><?= htmlspecialchars($f['type_frais_code']) ?></small>
                                            </td>
                                            <td class="text-end"><?= number_format($f['montant'], 2) ?> $</td>
                                            <td class="text-end"><?= number_format($f['montant_paye'], 2) ?> $</td>
                                            <td class="text-center">
                                                <?php if ($f['reste_a_payer'] <= 0): ?>
                                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Payé</span>
                                                <?php else: ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>En cours</span>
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
                
                <!-- Paiements récents -->
                <div class="col-lg-6">
                    <div class="card h-100 animate__animated animate__fadeInRight">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Paiements Récents</h5>
                            <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=paiements" class="btn btn-sm btn-outline-primary">
                                Voir tout
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th class="text-end">Montant</th>
                                            <th class="text-center">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($paiementsRecents)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Aucun paiement effectué
                                            </td>
                                        </tr>
                                        <?php else: ?>
                                        <?php foreach ($paiementsRecents as $p): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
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
            
            <!-- Quick Actions -->
            <div class="row g-4 mt-2">
                <div class="col-12">
                    <div class="card animate__animated animate__fadeInUp">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i>Actions Rapides</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=nouveauPaiement" class="btn btn-outline-primary w-100 py-3">
                                        <i class="bi bi-plus-circle fs-4 d-block mb-2"></i>
                                        Nouveau Paiement
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=paiements" class="btn btn-outline-success w-100 py-3">
                                        <i class="bi bi-list-ul fs-4 d-block mb-2"></i>
                                        Mes Paiements
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=frais" class="btn btn-outline-warning w-100 py-3">
                                        <i class="bi bi-cash-stack fs-4 d-block mb-2"></i>
                                        Frais à Payer
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=profil" class="btn btn-outline-info w-100 py-3">
                                        <i class="bi bi-person-gear fs-4 d-block mb-2"></i>
                                        Mon Profil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Changement d'Informations Académiques -->
            <?php 
            // Vérifier si l'étudiant a payé tous ses frais
            require_once 'app/models/Etudiant.php';
            $etudiantModel = new Etudiant();
            $peutChanger = $etudiantModel->aPayeTousLesFrais($etudiant['id']);
            ?>
            <div class="row g-4 mt-2">
                <div class="col-12">
                    <div class="card <?= $peutChanger ? 'border-success' : 'border-warning' ?> animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <div class="card-header <?= $peutChanger ? 'bg-success bg-opacity-10' : 'bg-warning bg-opacity-10' ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-arrow-repeat me-2 <?= $peutChanger ? 'text-success' : 'text-warning' ?>"></i>
                                    Changer d'Année/Promotion/Filière
                                </h5>
                                <?php if ($peutChanger): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Vous pouvez changer
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-exclamation-triangle me-1"></i>Avant de changer
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <p class="mb-0">
                                        <?php if ($peutChanger): ?>
                                            <strong>Félicitations !</strong> Vous avez payé tous vos frais. 
                                            Vous pouvez maintenant changer d'année académique, de promotion ou de filière.
                                        <?php else: ?>
                                            <strong>Attention !</strong> Vous devez payer tous vos frais avant de pouvoir 
                                            changer d'année académique, de promotion ou de filière.
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=changerInformations" 
                                       class="btn <?= $peutChanger ? 'btn-success' : 'btn-outline-warning' ?> btn-lg">
                                        <i class="bi bi-arrow-repeat me-2"></i>
                                        Changer Maintenant
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/layouts/footer.php'; ?>
