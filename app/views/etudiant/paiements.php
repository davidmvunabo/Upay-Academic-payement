<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=etudiant&action=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Mes Paiements</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h1 class="page-title"><i class="bi bi-credit-card me-2"></i>Mes Paiements</h1>
                <p class="page-subtitle">Historique de tous vos paiements</p>
            </div>
            <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=nouveauPaiement" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Nouveau Paiement
            </a>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <?php
        $enAttente = count(array_filter($paiements, fn($p) => $p['statut'] === 'en_attente'));
        $valides = count(array_filter($paiements, fn($p) => $p['statut'] === 'valide'));
        $rejetes = count(array_filter($paiements, fn($p) => $p['statut'] === 'rejete'));
        ?>
        <div class="col-md-4">
            <div class="card stats-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stats-value text-warning"><?= $enAttente ?></div>
                            <div class="stats-label">En Attente</div>
                        </div>
                        <div class="stats-icon"><i class="bi bi-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stats-value text-success"><?= $valides ?></div>
                            <div class="stats-label">Validés</div>
                        </div>
                        <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stats-value text-danger"><?= $rejetes ?></div>
                            <div class="stats-label">Rejetés</div>
                        </div>
                        <div class="stats-icon"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Paiements Table -->
    <div class="card animate__animated animate__fadeIn">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i>Liste des Paiements</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable" id="paiementsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>N° Reçu</th>
                            <th>Type de Frais</th>
                            <th>N° Transaction</th>
                            <th class="text-end">Montant</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($paiements)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                <p class="mb-2">Aucun paiement effectué</p>
                                <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=nouveauPaiement" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Effectuer un paiement
                                </a>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($paiements as $p): ?>
                        <tr>
                            <td>
                                <strong><?= date('d/m/Y', strtotime($p['created_at'])) ?></strong>
                                <br><small class="text-muted"><?= date('H:i', strtotime($p['created_at'])) ?></small>
                            </td>
                            <td>
                                <?php if ($p['numero_recu']): ?>
                                <span class="badge bg-light text-dark"><?= htmlspecialchars($p['numero_recu']) ?></span>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($p['type_frais_nom']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($p['annee_academique']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($p['numero_transaction']) ?></td>
                            <td class="text-end">
                                <strong><?= number_format($p['montant'], 2) ?> $</strong>
                            </td>
                            <td class="text-center">
                                <?php if ($p['statut'] === 'valide'): ?>
                                <span class="badge bg-success badge-status">
                                    <i class="bi bi-check-circle me-1"></i>Validé
                                </span>
                                <?php elseif ($p['statut'] === 'rejete'): ?>
                                <span class="badge bg-danger badge-status" data-bs-toggle="tooltip" title="<?= htmlspecialchars($p['motif_rejet'] ?? '') ?>">
                                    <i class="bi bi-x-circle me-1"></i>Rejeté
                                </span>
                                <?php else: ?>
                                <span class="badge bg-warning text-dark badge-status">
                                    <i class="bi bi-clock me-1"></i>En attente
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-primary view-details" 
                                            data-bs-toggle="modal" data-bs-target="#detailModal<?= $p['id'] ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <?php if ($p['statut'] === 'en_attente'): ?>
                                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=modifierPaiement&id=<?= $p['id'] ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Modifier le paiement">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php elseif ($p['statut'] === 'valide'): ?>
                                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=telechargerRecu&id=<?= $p['id'] ?>" 
                                       class="btn btn-sm btn-outline-success" title="Télécharger le reçu">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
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

<!-- Modales placées en dehors du tableau -->
<?php if (!empty($paiements)): ?>
    <?php foreach ($paiements as $p): ?>
    <!-- Modal Détails -->
    <div class="modal fade" id="detailModal<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-receipt me-2"></i>Détails du Paiement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Informations du Paiement</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td class="text-muted">N° Reçu:</td>
                                    <td><strong><?= htmlspecialchars($p['numero_recu'] ?? '-') ?></strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Type de Frais:</td>
                                    <td><?= htmlspecialchars($p['type_frais_nom']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Montant:</td>
                                    <td><strong class="text-primary"><?= number_format($p['montant'], 2) ?> $</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">N° Transaction:</td>
                                    <td><?= htmlspecialchars($p['numero_transaction']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Agent:</td>
                                    <td><?= htmlspecialchars($p['agent_paiement']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Date:</td>
                                    <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Statut:</td>
                                    <td>
                                        <?php if ($p['statut'] === 'valide'): ?>
                                        <span class="badge bg-success">Validé</span>
                                        <?php elseif ($p['statut'] === 'rejete'): ?>
                                        <span class="badge bg-danger">Rejeté</span>
                                        <?php else: ?>
                                        <span class="badge bg-warning text-dark">En attente</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                            
                            <?php if ($p['statut'] === 'rejete' && $p['motif_rejet']): ?>
                            <div class="alert alert-danger mt-3">
                                <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Motif du rejet</h6>
                                <p class="mb-0"><?= htmlspecialchars($p['motif_rejet']) ?></p>
                                <?php if ($p['date_limite_justification']): ?>
                                <hr>
                                <small>Date limite pour justification: <strong><?= date('d/m/Y', strtotime($p['date_limite_justification'])) ?></strong></small>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Bordereau</h6>
                            <div class="document-preview">
                                <?php 
                                $ext = pathinfo($p['fichier_bordereau'], PATHINFO_EXTENSION);
                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])): 
                                ?>
                                <img src="<?= APP_URL ?>/<?= htmlspecialchars($p['fichier_bordereau']) ?>" 
                                     alt="Bordereau" class="img-fluid rounded">
                                <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 4rem;"></i>
                                    <p class="mt-2 mb-0">Document PDF</p>
                                    <a href="<?= APP_URL ?>/<?= htmlspecialchars($p['fichier_bordereau']) ?>" 
                                       target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="bi bi-eye me-1"></i>Voir le document
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <?php if ($p['statut'] === 'valide'): ?>
                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=telechargerRecu&id=<?= $p['id'] ?>" 
                       class="btn btn-success">
                        <i class="bi bi-download me-2"></i>Télécharger le Reçu
                    </a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'app/views/layouts/footer.php'; ?>