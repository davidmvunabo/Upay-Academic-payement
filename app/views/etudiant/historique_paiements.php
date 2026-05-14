<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-clock-history me-2"></i>Historique Complet des Paiements</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=etudiant&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Historique</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=exporterHistoriquePDF" class="btn btn-outline-danger">
                <i class="bi bi-file-pdf me-2"></i>Exporter PDF
            </a>
        </div>
    </div>
    
    <!-- Statistiques globales -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-primary"><?= $historiqueComplet['statistiques']['nombre_inscriptions'] ?></div>
                    <p class="text-muted mb-0">Inscriptions totales</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-success"><?= $historiqueComplet['statistiques']['nombre_changements'] ?></div>
                    <p class="text-muted mb-0">Changements effectués</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-info"><?= $historiqueComplet['statistiques']['inscriptions_completes'] ?></div>
                    <p class="text-muted mb-0">Inscriptions complètes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-warning"><?= number_format($historiqueComplet['statistiques']['total_paye_toutes_inscriptions'], 2) ?> $</div>
                    <p class="text-muted mb-0">Total payé</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- État actuel -->
    <?php if ($historiqueComplet['statistiques']['etat_actuel']): ?>
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Inscription Actuelle</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Année Académique:</strong><br>
                    <span class="text-primary"><?= htmlspecialchars($historiqueComplet['statistiques']['etat_actuel']['annee_academique']) ?></span>
                </div>
                <div class="col-md-3">
                    <strong>Faculté:</strong><br>
                    <span class="text-primary"><?= htmlspecialchars($historiqueComplet['statistiques']['etat_actuel']['faculte_nom']) ?></span>
                </div>
                <div class="col-md-3">
                    <strong>Filière:</strong><br>
                    <span class="text-primary"><?= htmlspecialchars($historiqueComplet['statistiques']['etat_actuel']['filiere_nom']) ?></span>
                </div>
                <div class="col-md-3">
                    <strong>Promotion:</strong><br>
                    <span class="text-primary"><?= htmlspecialchars($historiqueComplet['statistiques']['etat_actuel']['promotion_nom']) ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="row g-4">
        <!-- Historique des inscriptions -->
        <div class="col-lg-8">
            <div class="card animate__animated animate__fadeInLeft">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-mortarboard me-2"></i>Historique des Inscriptions</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($historiqueComplet['historique_inscriptions'])): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            <p>Aucun historique d'inscription trouvé</p>
                        </div>
                    <?php else: ?>
                        <div class="timeline">
                            <?php foreach ($historiqueComplet['historique_inscriptions'] as $inscription): ?>
                                <div class="timeline-item <?= $inscription['statut'] === 'active' ? 'timeline-item-active' : '' ?>">
                                    <div class="timeline-marker bg-<?= $inscription['statut'] === 'active' ? 'primary' : ($inscription['tous_frais_payes'] ? 'success' : 'secondary') ?>"></div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">
                                                    <?= htmlspecialchars($inscription['filiere_nom']) ?> - 
                                                    <?= htmlspecialchars($inscription['promotion_nom']) ?>
                                                    <?php if ($inscription['statut'] === 'active'): ?>
                                                        <span class="badge bg-primary ms-2">Actuelle</span>
                                                    <?php endif; ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    <?= date('d/m/Y', strtotime($inscription['date_debut_inscription'])) ?>
                                                    <?php if ($inscription['date_fin_inscription']): ?>
                                                        - <?= date('d/m/Y', strtotime($inscription['date_fin_inscription'])) ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <?php if ($inscription['tous_frais_payes']): ?>
                                                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Tous frais payés</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>En cours</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <small class="text-muted">Année:</small><br>
                                                <strong><?= htmlspecialchars($inscription['annee_academique']) ?></strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Faculté:</small><br>
                                                <strong><?= htmlspecialchars($inscription['faculte_nom']) ?></strong>
                                            </div>
                                        </div>
                                        
                                        <?php if ($inscription['total_frais'] > 0): ?>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <small class="text-muted">Total frais:</small><br>
                                                <strong><?= number_format($inscription['total_frais'], 2) ?> $</strong>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-muted">Payé:</small><br>
                                                <strong class="text-success"><?= number_format($inscription['total_paye'], 2) ?> $</strong>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-muted">Reste:</small><br>
                                                <strong class="<?= $inscription['reste_a_payer'] > 0 ? 'text-warning' : 'text-success' ?>">
                                                    <?= number_format($inscription['reste_a_payer'], 2) ?> $
                                                </strong>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Historique des changements -->
        <div class="col-lg-4">
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>Historique des Changements</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($historiqueComplet['historique_changements'])): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-arrow-repeat fs-4 d-block mb-2"></i>
                            <p class="mb-0">Aucun changement effectué</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($historiqueComplet['historique_changements'] as $changement): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <span class="badge bg-info me-2"><?= ucfirst(htmlspecialchars($changement['type_changement'])) ?></span>
                                            </h6>
                                            <?php if ($changement['ancienne_filiere_nom'] !== $changement['nouvelle_filiere_nom']): ?>
                                                <div class="mb-1">
                                                    <small class="text-muted">Filière:</small><br>
                                                    <small>
                                                        <strong><?= htmlspecialchars($changement['ancienne_filiere_nom']) ?></strong>
                                                        <i class="bi bi-arrow-right mx-1"></i>
                                                        <strong><?= htmlspecialchars($changement['nouvelle_filiere_nom']) ?></strong>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if ($changement['ancienne_promotion_nom'] !== $changement['nouvelle_promotion_nom']): ?>
                                                <div class="mb-1">
                                                    <small class="text-muted">Promotion:</small><br>
                                                    <small>
                                                        <strong><?= htmlspecialchars($changement['ancienne_promotion_nom']) ?></strong>
                                                        <i class="bi bi-arrow-right mx-1"></i>
                                                        <strong><?= htmlspecialchars($changement['nouvelle_promotion_nom']) ?></strong>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if ($changement['ancienne_annee_academique'] !== $changement['nouvelle_annee_academique']): ?>
                                                <div class="mb-1">
                                                    <small class="text-muted">Année:</small><br>
                                                    <small>
                                                        <strong><?= htmlspecialchars($changement['ancienne_annee_academique']) ?></strong>
                                                        <i class="bi bi-arrow-right mx-1"></i>
                                                        <strong><?= htmlspecialchars($changement['nouvelle_annee_academique']) ?></strong>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <small class="text-muted">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                <?= date('d/m/Y H:i', strtotime($changement['date_changement'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline-item {
    position: relative;
    padding-bottom: 2rem;
    border-left: 2px solid #e9ecef;
    padding-left: 2rem;
    margin-left: 1rem;
}

.timeline-item:last-child {
    border-left: none;
}

.timeline-marker {
    position: absolute;
    left: -7px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-item-active .timeline-marker {
    width: 16px;
    height: 16px;
    left: -9px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
    100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
}

.timeline-content {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    border-left: 3px solid #dee2e6;
}

.timeline-item-active .timeline-content {
    background: #e7f1ff;
    border-left-color: #0d6efd;
}
</style>

<?php include 'app/views/layouts/footer.php'; ?>