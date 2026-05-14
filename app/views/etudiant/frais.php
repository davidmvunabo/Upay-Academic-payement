<?php include 'app/views/layouts/header.php'; ?>
<?php
// Calcul des totaux
$totalFrais = 0;
$totalPaye = 0;
foreach ($frais as $f) {
    $totalFrais += $f['montant'];
    $totalPaye += $f['montant_paye'] ?? 0;
}
$totalRestant = $totalFrais - $totalPaye;

?>
<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-cash-stack me-2"></i>Mes Frais Académiques</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=etudiant&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Frais</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <!-- Résumé -->
    <div class="row g-4 mb-4 stagger-animation">
        <div class="col-md-4">
            <div class="card stats-card primary h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-cash"></i></div>
                    <div class="stats-value"><?= number_format($totalFrais, 2) ?> $</div>
                    <div class="stats-label">Total à Payer</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card success h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stats-value text-success"><?= number_format($totalPaye, 2) ?> $</div>
                    <div class="stats-label">Total Payé</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card warning h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stats-value text-warning"><?= number_format($totalRestant, 2) ?> $</div>
                    <div class="stats-label">Reste à Payer</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Progression -->
    <div class="card mb-4 animate__animated animate__fadeInUp">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>Progression des paiements</span>
                <span class="fw-bold"><?= $totalFrais > 0 ? round(($totalPaye / $totalFrais) * 100) : 0 ?>%</span>
            </div>
            <div class="progress" style="height: 20px;">
                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                     style="width: <?= $totalFrais > 0 ? ($totalPaye / $totalFrais) * 100 : 0 ?>%">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Liste des frais -->
    <div class="card animate__animated animate__fadeInUp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Détail des Frais</h5>
            <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=nouveauPaiement" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Déclarer un Paiement
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Type de Frais</th>
                            <th class="text-end">Montant Total</th>
                            <th class="text-end">Montant Payé</th>
                            <th class="text-end">Reste</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($frais)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucun frais configuré pour votre promotion
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($frais as $f): ?>
                        <?php 
                            $paye = $f['montant_paye'] ?? 0;
                            $reste = $f['montant'] - $paye;
                            $estPaye = $reste <= 0;
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($f['type_frais_nom']) ?></strong>
                                <?php if ($f['description']): ?>
                                <br><small class="text-muted"><?= htmlspecialchars($f['description']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end"><?= number_format($f['montant'], 2) ?> $</td>
                            <td class="text-end text-success"><?= number_format($paye, 2) ?> $</td>
                            <td class="text-end <?= $reste > 0 ? 'text-warning' : 'text-success' ?>">
                                <?= number_format($reste, 2) ?> $
                            </td>
                            <td class="text-center">
                                <?php if ($estPaye): ?>
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Payé</span>
                                <?php else: ?>
                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Non payé</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (!$estPaye): ?>
                                <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=nouveauPaiement&type=<?= $f['type_frais_id'] ?>" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-credit-card me-1"></i>Payer
                                </a>
                                <?php else: ?>
                                <span class="text-success"><i class="bi bi-check-lg"></i></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($frais)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <th>Total</th>
                            <th class="text-end"><?= number_format($totalFrais, 2) ?> $</th>
                            <th class="text-end text-success"><?= number_format($totalPaye, 2) ?> $</th>
                            <th class="text-end text-warning"><?= number_format($totalRestant, 2) ?> $</th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Informations -->
    <div class="card mt-4 animate__animated animate__fadeInUp">
        <div class="card-body">
            <h6><i class="bi bi-info-circle me-2"></i>Informations Importantes</h6>
            <ul class="mb-0">
                <li>Les paiements doivent être effectués via Cash Express ou auprès d'un agent facultaire.</li>
                <li>Conservez toujours votre bordereau de paiement original.</li>
                <li>Après déclaration, votre paiement sera vérifié sous 48h ouvrables.</li>
                <li>En cas de rejet, vous disposez de 3 jours pour vous présenter à la comptabilité avec les justificatifs.</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'app/views/layouts/footer.php'; ?>
